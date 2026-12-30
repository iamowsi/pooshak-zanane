<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'total_price', 'status', 'shipping_address', 'phone'])]
class Order extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_SHIPPED = 'shipped';
    public const STATUS_DELIVERED = 'delivered';
    public const STATUS_CANCELED = 'canceled';

    public const STATUSES = [
        self::STATUS_PENDING => ['label' => 'در انتظار بررسی', 'badge' => 'warning text-dark'],
        self::STATUS_PAID => ['label' => 'پرداخت‌شده', 'badge' => 'info text-dark'],
        self::STATUS_SHIPPED => ['label' => 'ارسال‌شده', 'badge' => 'primary'],
        self::STATUS_DELIVERED => ['label' => 'تحویل‌شده', 'badge' => 'success'],
        self::STATUS_CANCELED => ['label' => 'لغوشده', 'badge' => 'danger'],
    ];

    protected function casts(): array
    {
        return [
            'total_price' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status]['label'] ?? $this->status;
    }

    public function statusBadgeClass(): string
    {
        return self::STATUSES[$this->status]['badge'] ?? 'secondary';
    }

    public function getFormattedTotalPriceAttribute(): string
    {
        return number_format((int) $this->total_price).' تومان';
    }
}
