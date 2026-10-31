<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    use HasTranslations;

    public $translatable = ['name'];

    protected $fillable = [
        'name',
        'slug',
        'status',
        'parent_id',
        'icon',
    ];

    protected $casts = [
        'name' => 'array',
        'status' => 'boolean',
    ];

    protected $appends = [
        'format_status',
        'translated_name',
    ];

    // relations

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id', 'id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id', 'id');
    }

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
