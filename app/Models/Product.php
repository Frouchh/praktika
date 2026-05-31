<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Support\ProductEmoji;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'price',
        'unit', 'stock', 'image', 'is_active', 'category_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price'     => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image && !Str::startsWith($this->image, ['http://', 'https://'])) {
            if (Storage::disk('public')->exists($this->image)) {
                return Storage::url($this->image);
            }
        }

        if ($this->image && Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        $local = "images/products/{$this->slug}.jpg";
        if (file_exists(public_path($local))) {
            return asset($local);
        }

        return '';
    }

    public function emoji(): string
    {
        return ProductEmoji::forName($this->name);
    }
}
