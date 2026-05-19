<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoachingSession extends Model
{
    use HasFactory;

    protected $table = 'coaching_sessions';

    protected $fillable = [
        'coach_id',
        'client_id',
        'scheduled_date',
        'scheduled_time',
        'duration_minutes',
        'status',
        'notes',
        'completed_at',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'completed_at' => 'datetime',
    ];

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }
}
