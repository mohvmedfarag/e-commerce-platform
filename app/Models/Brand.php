<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $fillable = [
        'name',
        'logo',
        'status',
    ];

    protected $casts = [
        'name' => 'array',
        'status' => 'boolean',
    ];

    protected $appends = [
        'format_status',
        'translated_name',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function getFormatStatusAttribute()
    {
        return $this->status ? __('dashboard.active') : __('dashboard.inactive');
    }

    public function getTranslatedNameAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->name[$locale] ?? $this->name['en'] ?? $this->name ?? '';
    }
}
