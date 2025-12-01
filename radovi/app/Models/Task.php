<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'naziv_rada',
        'naziv_rada_engleski',
        'zadatak_rada',
        'tip_studija',
        'accepted_student_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function applications()
    {
        return $this->hasMany(TaskApplication::class);
    }

    public function acceptedStudent()
    {
        return $this->belongsTo(User::class, 'accepted_student_id');
    }

    public function isAvailable()
    {
        return is_null($this->accepted_student_id);
    }
}