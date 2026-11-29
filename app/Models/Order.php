<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUS_PENDING = 'PENDING';

    public const STATUS_CONFIRMED = 'CONFIRMED';

    public const STATUS_PREPARING = 'PREPARING';

    public const STATUS_SHIPPING = 'SHIPPING';

    public const STATUS_COMPLETED = 'COMPLETED';

    public const STATUS_CANCELLED = 'CANCELLED';

    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'Chờ xác nhận',
        self::STATUS_CONFIRMED => 'Đã xác nhận',
        self::STATUS_PREPARING => 'Đang chuẩn bị',
        self::STATUS_SHIPPING => 'Đang giao',
        self::STATUS_COMPLETED => 'Hoàn thành',
        self::STATUS_CANCELLED => 'Đã hủy',
    ];

    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'order_code',
        'recipient_name',
        'phone',
        'address',
        'note',
        'total',
        'status',
        'cancel_reason',
        'cancelled_at',
        'cancelled_by',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'cancelled_at' => 'datetime',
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

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function canBeCancelledByBuyer(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'badge-status-pending',
            self::STATUS_CONFIRMED => 'badge-status-confirmed',
            self::STATUS_PREPARING => 'badge-status-preparing',
            self::STATUS_SHIPPING => 'badge-status-shipping',
            self::STATUS_COMPLETED => 'badge-status-completed',
            self::STATUS_CANCELLED => 'badge-status-cancelled',
            default => 'badge-status-pending',
        };
    }

    public static function generateUniqueCode(): string
    {
        do {
            $code = 'DH'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (self::query()->where('order_code', $code)->exists());

        return $code;
    }
}
