<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business_name',
        'gst_number',
        'business_type',
        'address',
        'city',
        'state',
        'description',
        'logo',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
        ];
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper methods
    public function isVerified(): bool
    {
        return !is_null($this->verified_at);
    }

    public function getCompletionPercentage(): int
    {
        $fields = [
            'business_name',
            'business_type',
            'address',
            'city',
            'state',
            'gst_number',
            'description',
            'logo',
        ];

        $filled = 0;
        foreach ($fields as $field) {
            if (!empty($this->$field)) {
                $filled++;
            }
        }

        return (int) (($filled / count($fields)) * 100);
    }
}