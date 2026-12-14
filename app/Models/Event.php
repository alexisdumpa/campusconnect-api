<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'location',
        'date',
        'time_start',
        'time_end',
        'category',
        'capacity',
        'is_free',
        'status',
        'contact_email',
        'registration_deadline',
        'is_full',
    ];

    protected $casts = [
        'date'                  => 'date',
        'time_start'            => 'datetime:H:i:s',
        'time_end'              => 'datetime:H:i:s',
        'is_free'               => 'boolean',
        'is_full'               => 'boolean',
        'registration_deadline' => 'date',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(EventRsvp::class);
    }

    public function attendees()
    {
        return $this->belongsToMany(User::class, 'event_rsvps')
                    ->withPivot('status', 'rsvp_at')
                    ->withTimestamps();
    }

    // Computed accessors
    public function getRsvpCountAttribute(): int
    {
        return $this->rsvps()->count();
    }

    public function getSeatsAvailableAttribute(): int
    {
        return max(0, $this->capacity - $this->rsvp_count);
    }

    // Query Scopes
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }
}