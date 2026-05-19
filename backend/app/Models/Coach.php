<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coach extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specializations',
        'bio',
        'experience_years',
        'certifications',
        'hourly_rate',
        'availability_status',
        'profile_image_url',
    ];

    protected $casts = [
        'specializations' => 'array',
        'certifications' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    public function clients()
    {
        return $this->belongsToMany(User::class, 'coach_clients')
            ->withPivot('start_date', 'end_date', 'status')
            ->withTimestamps();
    }

    public function coachingSessions()
    {
        return $this->hasMany(CoachingSession::class);
    }
}
