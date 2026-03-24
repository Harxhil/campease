<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'vendor_id',
        'amount',
        'payment_gateway',
        'transaction_id',
        'status',
        'payment_method',
        'paid_at',
        'refunded_at',
        'gateway_response',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'refunded_at' => 'datetime',
            'gateway_response' => 'array',
        ];
    }

    // Relationships
    public function application()
    {
        return $this->belongsTo(VendorApplication::class, 'application_id');
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    // Helper methods
    public function isSuccess(): bool
    {
        return $this->status === 'success';
    }

    public function isRefunded(): bool
    {
        return $this->status === 'refunded';
    }
}