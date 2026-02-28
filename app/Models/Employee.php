<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'designation',
        'join_date',
        'is_active',
    ];

    protected $casts = [
        'join_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function getIsFlaggedAttribute(): bool
    {
        if (!$this->is_active || !$this->join_date) {
            return false;
        }

        return Carbon::parse($this->join_date)->lte(now()->subYears(5));
    }
}
