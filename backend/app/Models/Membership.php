<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    use HasFactory;

    protected $table = 'memberships';

    protected $fillable = [
        'user_id',
        'membership_type',
        'start_date',
        'end_date',
        'status',
        'auto_renew',
        'price',
        'freeze_until',
        'freeze_reason',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'freeze_until' => 'date',
        'auto_renew' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isActive()
    {
        return $this->status === 'active' && now()->isBefore($this->end_date);
    }

    public function isExpiring()
    {
        return $this->isActive() && now()->diffInDays($this->end_date) <= 7;
    }
}
