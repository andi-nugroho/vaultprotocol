<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'room_id',
        'start_rent',
        'due_date',
        'status'
    ];

    protected $casts = [
        'start_rent' => 'date',
        'due_date' => 'date',
    ];

    protected $appends = ['days_remaining', 'total_saved', 'progress_percent'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function getDaysRemainingAttribute()
    {
        if (!$this->due_date) return 0;
        return max(0, Carbon::now()->diffInDays($this->due_date, false));
    }

    public function getTotalSavedAttribute()
    {
        return 0; // Stub for requested computed accessor
    }

    public function getProgressPercentAttribute()
    {
        return 0; // Stub for requested computed accessor
    }
}
