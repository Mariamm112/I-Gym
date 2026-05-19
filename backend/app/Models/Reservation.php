<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'course_schedule_id',
        'status',
        'reserved_at',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected $casts = [
        'reserved_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function schedule()
    {
        return $this->belongsTo(CourseSchedule::class, 'course_schedule_id');
    }

    public function attendance()
    {
        return $this->hasOne(Attendance::class);
    }

    public function canBeCancelled()
    {
        return $this->status === 'confirmed' && !$this->cancelled_at;
    }
}
