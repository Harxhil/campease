<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'college_id',
        'name',
        'description',
        'banner_image',
        'start_date',
        'end_date',
        'venue',
        'status',
        'application_deadline',
        'total_stalls',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'application_deadline' => 'date',
        ];
    }

    // Relationships
    public function college()
    {
        return $this->belongsTo(College::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function organizers()
    {
        return $this->belongsToMany(User::class, 'event_organizers')
            ->withTimestamps()
            ->withPivot('permissions', 'assigned_at');
    }

    public function stallCategories()
    {
        return $this->hasMany(StallCategory::class);
    }

    public function stalls()
    {
        return $this->hasMany(Stall::class);
    }

    public function applications()
    {
        return $this->hasMany(VendorApplication::class);
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', now());
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['published', 'ongoing']);
    }

    // Helper methods
    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function isAcceptingApplications(): bool
    {
        return $this->status === 'published' && 
               $this->application_deadline->isFuture();
    }

    public function getAvailableStallsCount(): int
    {
        return $this->stalls()->where('status', 'available')->count();
    }
}