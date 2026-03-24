<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StallCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'price',
        'max_stalls',
        'description',
        'requirements',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'requirements' => 'array',
        ];
    }

    // Relationships
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function stalls()
    {
        return $this->hasMany(Stall::class, 'category_id');
    }

    public function applications()
    {
        return $this->hasMany(VendorApplication::class, 'category_id');
    }
}