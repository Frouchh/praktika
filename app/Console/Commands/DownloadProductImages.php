<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\ProductImageCatalog;
use App\Services\ProductImageGenerator;
use App\Services\ProductImageNormalizer;
use App\Services\WikimediaImageResolver;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DownloadProductImages extends Command
{
    protected $signature = 'products:download-images
                            {--force : Перекачать все изображения}
                            {--fresh : Удалить старые фото перед загрузкой}
                            {--slug= : Только товар с указанным slug}';

    protected $description = 'Скачать фото товаров (Wikimedia Commons) в едином формате 800×600';

    public function handle(
        ProductImageCatalog $catalog,
        ProductImageNormalizer $normalizer,
        WikimediaImageResolver $resolver,
        ProductImageGenerator $generator,
    ): int
    {
        Storage::disk('public')->makeDirectory('products');

        if ($this->option('fresh')) {
            foreach (Storage::disk('public')->files('products') as $file) {
                Storage::disk('public')->delete($file);
            }
            $this->info('Старые фото удалены.');
        }

        $products = Product::query()
            ->when($this->option('slug'), fn ($q, $slug) => $q->where('slug', $slug))
            ->get();
        $bar = $this->output->createProgressBar($products->count());
        $bar->start();

        $ok = 0;
        $fail = 0;

        foreach ($products as $product) {
            $path = "products/{$product->slug}.jpg";

            if (!$this->option('force') && $this->hasValidImage($path)) {
                if ($product->image !== $path) {
                    $product->touch();
                    $product->update(['image' => $path]);
                }
                $bar->advance();
                $ok++;
                continue;
            }

            $saved = false;

            foreach ($catalog->urlsFor($product, $resolver) as $url) {
                $body = $this->fetchImage($url);
                if ($body === null) {
                    continue;
                }

                $normalized = $normalizer->normalize($body) ?? $body;
                Storage::disk('public')->put($path, $normalized);
                $product->update(['image' => $path]);
                $product->touch();
                $saved = true;
                $ok++;
                break;
            }

            if (!$saved && $generator->generate($product)) {
                $product->touch();
                $saved = true;
                $ok++;
            }

            if (!$saved) {
                $this->newLine();
                $this->warn("Не удалось: {$product->name}");
                $fail++;
            }

            usleep(120000);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Готово: {$ok} фото, ошибок: {$fail}");

        if (!extension_loaded('gd')) {
            $this->warn('Включите extension=gd в php.ini для единого размера и белого фона картинок.');
        }

        return self::SUCCESS;
    }

    private function hasValidImage(string $path): bool
    {
        if (!Storage::disk('public')->exists($path)) {
            return false;
        }

        $body = Storage::disk('public')->get($path);

        return strlen($body) > 5000 && $this->looksLikeImage($body);
    }

    private function fetchImage(string $url): ?string
    {
        try {
            $response = Http::timeout(25)
                ->withHeaders(['User-Agent' => 'Ovoshchebaza/1.0 (Laravel; product images)'])
                ->withOptions(['allow_redirects' => true, 'verify' => false])
                ->get($url);

            if ($response->successful() && $this->looksLikeImage($response->body())) {
                return $response->body();
            }
        } catch (\Throwable) {
            // fallback
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: Ovoshchebaza/1.0\r\n",
                'timeout' => 25,
                'follow_location' => 1,
            ],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);

        $body = @file_get_contents($url, false, $context);

        return is_string($body) && $this->looksLikeImage($body) ? $body : null;
    }

    private function looksLikeImage(string $body): bool
    {
        if (strlen($body) < 3000) {
            return false;
        }

        return str_starts_with($body, "\xFF\xD8\xFF")
            || str_starts_with($body, "\x89PNG\r\n\x1a\n");
    }
}
