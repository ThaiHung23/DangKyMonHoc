<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'email'];

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')
                    ->withTimestamps();
    }

    // Tính tổng tín chỉ
    public function getTotalCreditsAttribute()
    {
        return $this->courses->sum('credits');
    }
}