<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Setting extends Model
{
    use HasFactory, HasTranslations;
    protected $table = 'settings';
    protected $fillable = [
        'site_name',
        'site_desc',
        'site_phone',
        'site_address',
        'site_email',
        'email_support',
        'facebook',
        'instagram',
        'youtube',
        'github',
        'linkedin',
        'logo',
        'favicon',
        'meta_desc',
        'site_copyright',
        'promotion_video_url'
    ];

    protected $translatable = [
        'site_name',
        'site_desc',
        'site_address',
        'meta_desc',
        'site_copyright'
    ];

    public function getLogoAttribute()
    {
        return 'uploads/settings/' . $this->attributes['logo'];
    }

    public function getFaviconAttribute()
    {
        return 'uploads/settings/' . $this->attributes['favicon'];
    }
}
