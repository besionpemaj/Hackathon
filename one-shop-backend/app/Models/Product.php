<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'brand',
        'category_id',
        'base_price',
        'description',
        'specs',
        'image_2d',
        'rating',
        'review_count',
        'year',
        'os',
        'colors',
        'storage_options',
        'is_featured',
        'is_trending',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'rating' => 'decimal:1',
        'is_featured' => 'boolean',
        'is_trending' => 'boolean',
        'specs' => 'array',
        'colors' => 'array',
        'storage_options' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function accessories(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_accessories', 'product_id', 'accessory_id');
    }

    public function recommendedFor(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_accessories', 'accessory_id', 'product_id');
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }

    public function specValues(): HasMany
    {
        return $this->hasMany(ProductSpecValue::class);
    }

    public function has3dModel(): bool
    {
        return !empty($this->model_3d_url);
    }
}
