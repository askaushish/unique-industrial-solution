<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $appends = ['image_url'];

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'price',
        'compare_price',
        'stock',
        'low_stock_threshold',
        'status',
        'featured',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'status' => 'boolean',
        'featured' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function getImageUrlAttribute(): string
    {
        $placeholder = asset('frontend/images/product-placeholder.jpg');

        $imagePath = null;

        if (!empty($this->primaryImage?->image_path)) {
            $imagePath = $this->primaryImage->image_path;
        } elseif ($this->relationLoaded('images') && $this->images->count()) {
            $imagePath = $this->images->first()->image_path;
        } else {
            $firstImage = $this->images()->orderBy('sort_order')->first();
            if ($firstImage && !empty($firstImage->image_path)) {
                $imagePath = $firstImage->image_path;
            }
        }

        if (!$imagePath) {
            return $placeholder;
        }

        if (Str::startsWith($imagePath, ['http://', 'https://'])) {
            return $imagePath;
        }

        return asset('storage/' . ltrim($imagePath, '/'));
    }
}
