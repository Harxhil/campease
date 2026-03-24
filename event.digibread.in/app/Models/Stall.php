<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stall extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'category_id',
        'position',
        'row',
        'column',
        'status',
    ];

    // Relationships
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function category()
    {
        return $this->belongsTo(StallCategory::class, 'category_id');
    }

    public function application()
    {
        return $this->hasOne(VendorApplication::class);
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeBooked($query)
    {
        return $query->where('status', 'booked');
    }

    // Helper methods
    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }
}