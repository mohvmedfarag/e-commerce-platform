<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Config;
use Spatie\Translatable\HasTranslations;

class Country extends Model
{
    use HasTranslations;

    public $translatable = ['name'];

    protected $fillable = [
        'name',
        'phone_code',
        'is_active',
        'flag_code',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'status_text',
        'users_count',
    ];

    public function governorates()
    {
        return $this->hasMany(Governorate::class, 'country_id', 'id');
    }

    public function cities()
    {
        return $this->hasManyThrough(
            City::class,          // Final model
            Governorate::class,   // Intermediate model

            'country_id',         // FK on governorates table
            'governorate_id',     // FK on cities table

            'id',                 // Local key on countries table
            'id'                  // Local key on governorates table
        );
    }

    public function getStatusTextAttribute()
    {
        if (Config::get('app.locale') == 'ar') {
            return $this->attributes['is_active']
                ? 'مفعل'
                : 'غير مفعل';
        }

        return $this->attributes['is_active']
            ? 'Active'
            : 'Inactive';
    }

    public function users()
    {
        return $this->hasMany(User::class, 'country_id', 'id');
    }

    public function getUsersCountAttribute()
    {
        return $this->users()->count();
    }
}
