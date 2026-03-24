<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'status',
        'last_seen_at', // <--- IMPORTANT: Required for Online Status
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_seen_at' => 'datetime', // <--- Add this to auto-convert to Carbon
        ];
    }

    // ... (Keep all your existing relationships and helper methods below) ...

    public function vendorProfile()
    {
        return $this->hasOne(VendorProfile::class);
    }

    public function college()
    {
        return $this->hasOne(College::class, 'admin_user_id');
    }

    public function applications()
    {
        return $this->hasMany(VendorApplication::class, 'vendor_id');
    }

    public function assignedEvents()
    {
        return $this->belongsToMany(Event::class, 'event_organizers')
            ->withTimestamps()
            ->withPivot('permissions', 'assigned_at');
    }

    public function createdEvents()
    {
        return $this->hasMany(Event::class, 'created_by');
    }

    // Scopes
    public function scopeVendors($query)
    {
        return $query->where('role', 'vendor');
    }

    public function scopeOrganizers($query)
    {
        return $query->where('role', 'organizer');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Helper methods
    public function isVendor(): bool
    {
        return $this->role === 'vendor';
    }

    public function isOrganizer(): bool
    {
        return $this->role === 'organizer';
    }

    public function isCollegeAdmin(): bool
    {
        return $this->role === 'college_admin';
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }
}