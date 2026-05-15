<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property string $recipient_name
 * @property string $recipient_phone
 * @property float $total
 * @property string $status
 * @property string $shipping_address
 * @property string|null $notes
 * @property string|null $tracking_number
 * @property string $order_status
 * @property string|null $payment_proof
 * @property \Illuminate\Support\Carbon|null $paid_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\TransactionDetail[] $details
 */
class Transaction extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'recipient_name', 'recipient_phone', 'total', 'status', 'shipping_address', 'notes', 'tracking_number', 'order_status', 'payment_proof', 'paid_at'];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
