<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Attribute extends Model
{
    use HasFactory, HasTranslations;

    protected $translatable = [
        'name',
    ];
    protected $fillable = [
        'name',
    ];

    protected $casts = [
        'name' => 'array',
    ];

    protected $appends = [
        'translated_name',
    ];

    public function values()
    {
        return $this->hasMany(AttributeValue::class);
    }

    public function getTranslatedNameAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->name[$locale] ?? $this->name['en'] ?? $this->name ?? '';
    }
}
