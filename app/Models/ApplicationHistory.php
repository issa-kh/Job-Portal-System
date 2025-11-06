<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationHistory extends Model
{
    use HasFactory;


    protected $fillable = [
        'application_id',
        'action',
        'note',
        'at',
    ];

    protected $casts = [
        'at' => 'datetime',
    ];

    // Relations
    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}