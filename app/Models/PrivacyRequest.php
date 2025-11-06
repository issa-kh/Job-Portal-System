<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PrivacyRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'status',
        'note',
        'admin_note',
        'export_file_path',
        'approved_at',
        'completed_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeExport($query)
    {
        return $query->where('type', 'export');
    }

    public function scopeDelete($query)
    {
        return $query->where('type', 'delete');
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // Helpers
    public function isExport(): bool
    {
        return $this->type === 'export';
    }

    public function isDelete(): bool
    {
        return $this->type === 'delete';
    }

    public function approve(?string $note = null): void
    {
        $this->update([
            'status' => 'approved',
            'admin_note' => $note,
            'approved_at' => now(),
        ]);
    }

    public function deny(?string $note = null): void
    {
        $this->update([
            'status' => 'denied',
            'admin_note' => $note,
        ]);
    }

    public function complete(?string $filePath = null): void
    {
        $this->update([
            'status' => 'completed',
            'export_file_path' => $filePath,
            'completed_at' => now(),
        ]);
    }
}