<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'reporter_id',
        'subject',
        'description',
        'entity_type',
        'entity_id',
        'status',
        'admin_note',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    // Relations
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function entity()
    {
        return $this->morphTo();
    }

    // Scopes
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    public function scopeDismissed($query)
    {
        return $query->where('status', 'dismissed');
    }

    // Helpers
    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    public function isResolved(): bool
    {
        return $this->status === 'resolved';
    }

    public function markAsResolved(?string $note = null): void
    {
        $this->update([
            'status' => 'resolved',
            'admin_note' => $note,
            'resolved_at' => now(),
        ]);
    }

    public function dismiss(?string $note = null): void
    {
        $this->update([
            'status' => 'dismissed',
            'admin_note' => $note,
            'resolved_at' => now(),
        ]);
    }
}