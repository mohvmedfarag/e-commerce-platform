<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Governorate extends Model
{
    use HasTranslations;

    public $translatable = ['name'];

    protected $fillable = [
        'name',
        'country_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'status_text',
    ];

    public function getStatusTextAttribute()
    {
        if (app()->getLocale() == 'ar') {
            return $this->attributes['is_active']
                ? 'مفعل'
                : 'غير مفعل';
        }

        return $this->attributes['is_active']
            ? 'Active'
            : 'Inactive';
    }

    public function country(){
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function cities(){
        return $this->hasMany(City::class, 'governorate_id', 'id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'governorate_id', 'id');
    }

    public function shippingCost()
    {
        return $this->hasOne(ShippingGovernorate::class, 'governorate_id', 'id');
    }
}
