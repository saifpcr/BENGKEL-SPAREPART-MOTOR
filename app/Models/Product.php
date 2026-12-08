<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'gallery', 'brand', 'fits', 'quality',
        'name',
        'slug',
        'sku',
        'description',
        'price',
        'stock',
        'image',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'gallery' => 'array',
    ];

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return asset('storage/'.$this->image);
        }
        $files = ['oli-mesin' => 'oli-castrol', 'kampas-rem' => 'kampas-rem', 'busi' => 'busi-ngk',
            'rantai-motor' => 'rantai-motor', 'aki' => 'aki-gs', 'ban-motor' => 'ban-motor'];

        return asset('images/'.($files[$this->category?->slug] ?? 'banner-bengkel').'.jpg');
    }
}
