<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    protected $fillable = [
        'user_id',
        'subject_code',
        'subject_name',
        'room',
        'instructor',
        'day',
        'time_start',
        'time_end',
        'semester',
        'school_year'
    ];

    protected $casts = [
        'time_start' => 'datetime:H:i:s',
        'time_end' => 'datetime:H:i:s'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeCurrentSemester($query)
    {
        return $query->where('school_year', '2026-2027')
                     ->where('semester', '1st');
    }
}