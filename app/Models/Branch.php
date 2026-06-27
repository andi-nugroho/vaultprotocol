<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'manager_name',
        'phone',
        'electricity_rate',
        'water_rate',
    ];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }
}
