<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StoreOrder extends Model
{
    protected $fillable = ['public_id', 'user_id', 'customer_name', 'customer_email', 'customer_phone', 'delivery_address', 'delivery_location_label', 'delivery_latitude', 'delivery_longitude', 'delivery_distance_km', 'delivery_rate_tier', 'fulfillment', 'payment_method', 'status', 'total_amount', 'shipping_fee', 'payment_proof_path', 'payment_status'];

    protected function casts(): array
    {
        return ['total_amount' => 'decimal:2', 'shipping_fee' => 'decimal:2', 'delivery_distance_km' => 'decimal:2'];
    }

    public function items(): HasMany
    {
        return $this->hasMany(StoreOrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function googleMapsUrl(): ?string
    {
        if ($this->delivery_latitude !== null && $this->delivery_longitude !== null) {
            $query = $this->delivery_latitude.','.$this->delivery_longitude;
        } elseif (filled($this->delivery_address)) {
            $query = $this->delivery_address;
        } else {
            return null;
        }

        return 'https://www.google.com/maps/search/?api=1&query='.urlencode($query);
    }
}
