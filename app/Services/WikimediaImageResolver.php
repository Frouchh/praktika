<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WikimediaImageResolver
{
    public function directUrl(string $filename, int $width = 800): ?string
    {
        try {
            $response = Http::timeout(15)
                ->withHeaders(['User-Agent' => 'Ovoshchebaza/1.0 (Laravel; educational project)'])
                ->withOptions(['verify' => false])
                ->get('https://commons.wikimedia.org/w/api.php', [
                    'action' => 'query',
                    'titles' => 'File:' . $filename,
                    'prop' => 'imageinfo',
                    'iiprop' => 'url',
                    'iiurlwidth' => $width,
                    'format' => 'json',
                ]);

            if (!$response->successful()) {
                return null;
            }

            $pages = $response->json('query.pages') ?? [];

            foreach ($pages as $page) {
                if (isset($page['missing'])) {
                    continue;
                }

                $info = $page['imageinfo'][0] ?? null;
                if ($info) {
                    return $info['thumburl'] ?? $info['url'] ?? null;
                }
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }

    /** @return list<string> */
    public function searchFilenames(string $query, int $limit = 5): array
    {
        try {
            $response = Http::timeout(15)
                ->withHeaders(['User-Agent' => 'Ovoshchebaza/1.0 (Laravel; educational project)'])
                ->withOptions(['verify' => false])
                ->get('https://commons.wikimedia.org/w/api.php', [
                    'action' => 'query',
                    'generator' => 'search',
                    'gsrsearch' => $query,
                    'gsrnamespace' => 6,
                    'gsrlimit' => $limit,
                    'prop' => 'imageinfo',
                    'iiprop' => 'url',
                    'iiurlwidth' => 800,
                    'format' => 'json',
                ]);

            if (!$response->successful()) {
                return [];
            }

            $pages = $response->json('query.pages') ?? [];
            $files = [];

            foreach ($pages as $page) {
                $title = $page['title'] ?? '';
                if (str_starts_with($title, 'File:')) {
                    $files[] = substr($title, 5);
                }
            }

            return $files;
        } catch (\Throwable) {
            return [];
        }
    }
}
