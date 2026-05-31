<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_status_id',
        'order_number',
        'customer_name',
        'phone',
        'email',
        'address',
        'comment',
        'total_amount',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(OrderStatus::class, 'order_status_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status?->code) {
            'pending' => 'badge-yellow',
            'processing' => 'badge-blue',
            'shipped' => 'badge-gray',
            'delivered' => 'badge-green',
            'cancelled' => 'badge-red',
            default => 'badge-gray',
        };
    }
}
