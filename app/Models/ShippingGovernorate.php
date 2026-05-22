<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingGovernorate extends Model
{
    protected $fillable = [
        'governorate_id',
        'shipping_cost',
    ];

    public function governorate()
    {
        return $this->belongsTo(Governorate::class, 'governorate_id', 'id');
    }
}
