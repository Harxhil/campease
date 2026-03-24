<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class College extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'logo',
        'contact_email',
        'contact_phone',
        'address',
        'admin_user_id',
        'commission_percentage',
        'status',
        'subscription_expires_at',
    ];

    protected function casts(): array
    {
        return [
            'commission_percentage' => 'decimal:2',
            'subscription_expires_at' => 'datetime',
        ];
    }

    // Relationships
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_user_id');
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Helper methods
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function hasActiveSubscription(): bool
    {
        return $this->subscription_expires_at && 
               $this->subscription_expires_at->isFuture();
    }
}