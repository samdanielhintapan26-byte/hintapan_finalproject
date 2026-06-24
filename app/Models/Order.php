<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    public const TYPE_ORDER = 'order';
    public const TYPE_REFILL = 'refill';

    public const STATUS_PENDING = 'pending';
    public const STATUS_PREPARING = 'preparing';
    public const STATUS_ONGOING = 'ongoing';
    public const STATUS_DELIVERED = 'delivered';

    protected $fillable = [
        'user_id',
        'product_id',
        'customer_name',
        'customer_phone',
        'address',
        'note',
        'order_type',
        'status',
        'quantity',
        'unit_price',
        'total_price',
        'payment_method',
        'reference_number',
        'proof_of_payment',
        'walk_in',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'walk_in' => 'boolean',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}