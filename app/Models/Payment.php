<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id', 'plan_id', 'payment_method', 'billing_cycle',
        'amount', 'currency', 'status',
        'mpesa_phone', 'mpesa_checkout_request_id',
        'mpesa_merchant_request_id', 'mpesa_receipt_number',
        'mpesa_transaction_date',
        'paypal_order_id', 'paypal_payer_id', 'paypal_capture_id',
        'transaction_id', 'gateway_response', 'failure_reason', 'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'plan_id');
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'completed' => '#10B981',
            'failed'    => '#EF4444',
            'pending'   => '#F59E0B',
            default     => '#6B7280',
        };
    }

    public function getMethodIconAttribute(): string
    {
        return match($this->payment_method) {
            'mpesa'  => '📱',
            'paypal' => '🅿️',
            'card'   => '💳',
            default  => '💰',
        };
    }
}
