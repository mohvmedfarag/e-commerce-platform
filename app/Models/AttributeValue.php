<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class AttributeValue extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'attribute_id',
        'value',
    ];

    protected $translatable = [
        'value',
    ];

    protected $casts = [
        'value' => 'array',
    ];

    protected $appends = [
        'translated_value',
    ];

    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }

    public function productVariants()
    {
        return $this->belongsToMany(ProductVariant::class, 'variant_attribute_values');
    }

    public function getTranslatedValueAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->value[$locale] ?? $this->value['en'] ?? $this->value ?? '';
    }
}
