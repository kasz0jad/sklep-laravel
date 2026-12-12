<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id', 'total', 'status',
    'shipping_name', 'shipping_phone', 'shipping_address',
    'shipping_street', 'shipping_house_number', 'shipping_postcode', 'shipping_city',
])]
class Order extends Model
{
    // jedno zamówienie ma wiele pozycji
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // zamówienie nalezy do jednego użytkownika
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}