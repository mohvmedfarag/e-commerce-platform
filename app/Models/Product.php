<?php

namespace App\Models;

use App\Models\Brand;
use App\Models\Category;
use App\Models\ProductImage;
use App\Models\ProductPreview;
use App\Models\ProductVariant;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'name',
        'desc',
        'small_desc',
        'price',
        'discount',
        'start_discount',
        'end_discount',
        'manage_stock',
        'quantity',
        'views',
        'available_in_stock',
        'status',
        'sku',
        'available_for',
        'category_id',
        'brand_id',
        'has_discount',
        'has_variants',
    ];

    protected $casts = [
        'has_discount' => 'boolean',
        'has_variants' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->sku)) {
                $product->sku = self::generateUniqueSku();
            }
        });
    }

    public static function generateUniqueSku(): string
    {
        $prefix = 'PRD';
        $timestamp = now()->format('YmdHis');
        $random = Str::upper(Str::random(6));
        $sku = "{$prefix}-{$timestamp}-{$random}";

        while (self::where('sku', $sku)->exists()) {
            $random = Str::upper(Str::random(6));
            $sku = "{$prefix}-{$timestamp}-{$random}";
        }

        return $sku;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'product_tags');
    }

    public function previews()
    {
        return $this->hasMany(ProductPreview::class);
    }


}
