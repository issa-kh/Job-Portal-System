<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
        'employer_id',
        'title',
        'company',
        'description',
        'location',
        'type',
        'remote',
        'paid',
        'published',
        'latitude',
        'longitude',
        'requirements',
        'images',
        'website',
        'apply_url',
        'links',
        'verification_status',
        'verified_at',
    ];

    protected $casts = [
        'remote' => 'boolean',
        'paid' => 'boolean',
        'published' => 'boolean',
        'requirements' => 'array',
        'images' => 'array',
        'links' => 'array',
        'verified_at' => 'datetime',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    // Relations
    public function employer()
    {
        return $this->belongsTo(User::class, 'employer_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function reports()
    {
        return $this->morphMany(Report::class, 'entity');
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('published', true);
    }

    public function scopeRemote($query)
    {
        return $query->where('remote', true);
    }

    public function scopePaid($query)
    {
        return $query->where('paid', true);
    }

    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeVerified($query)
    {
        return $query->where('verification_status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('verification_status', 'pending');
    }

    public function scopeSearch($query, $search)
    {
        return $query->whereFullText(['title', 'description', 'company'], $search);
    }

    // Helpers
    public function isPublished(): bool
    {
        return $this->published;
    }

    public function isVerified(): bool
    {
        return $this->verification_status === 'approved';
    }

    public function isPending(): bool
    {
        return $this->verification_status === 'pending';
    }
}