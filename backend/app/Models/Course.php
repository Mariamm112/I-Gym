<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'course_category_id',
        'coach_id',
        'capacity',
        'duration_minutes',
        'difficulty_level',
        'room',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(CourseCategory::class, 'course_category_id');
    }

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function schedules()
    {
        return $this->hasMany(CourseSchedule::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function getCurrentCapacity()
    {
        $today = now()->toDateString();
        return $this->reservations()
            ->whereHas('schedule', function($q) use ($today) {
                $q->whereDate('start_time', $today);
            })
            ->count();
    }

    public function isNearCapacity()
    {
        return $this->getCurrentCapacity() >= ($this->capacity * 0.9);
    }

    public function isAtCapacity()
    {
        return $this->getCurrentCapacity() >= $this->capacity;
    }
}
