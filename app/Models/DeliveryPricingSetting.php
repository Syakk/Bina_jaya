<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryPricingSetting extends Model
{
    protected $fillable = ['origin_latitude', 'origin_longitude', 'fee_up_to_3_km', 'fee_up_to_8_km', 'fee_up_to_15_km'];
}
