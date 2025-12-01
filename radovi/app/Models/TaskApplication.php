<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'student_id',
        'status',
        'priority',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function isPriorityOne()
    {
        return $this->priority === 1;
    }
}
