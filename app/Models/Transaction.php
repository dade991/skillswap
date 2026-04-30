<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'swap_request_id', 'transaction_id',
        'payment_method', 'type', 'status', 'amount',
        'commission', 'net_amount', 'currency',
        'metadata', 'completed_at'
    ];

    protected $casts = [
        'metadata' => 'array',
        'completed_at' => 'datetime',
        'amount' => 'decimal:2',
        'commission' => 'decimal:2',
        'net_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function swapRequest()
    {
        return $this->belongsTo(SwapRequest::class);
    }

    // Auto generate transaction ID
    public static function boot()
    {
        parent::boot();
        static::creating(function ($transaction) {
            $transaction->transaction_id = 'TXN-' . strtoupper(Str::random(12));
        });
    }

    // Complete transaction
    public function complete()
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now()
        ]);
    }

    // Refund transaction
    public function refund()
    {
        $this->update(['status' => 'refunded']);

        self::create([
            'user_id' => $this->user_id,
            'swap_request_id' => $this->swap_request_id,
            'payment_method' => $this->payment_method,
            'type' => 'refund',
            'status' => 'completed',
            'amount' => $this->amount,
            'commission' => 0,
            'net_amount' => $this->amount,
            'currency' => $this->currency,
            'completed_at' => now()
        ]);
    }
}