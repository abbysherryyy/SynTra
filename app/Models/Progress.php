<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Progress extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'teacher_id',
        'session_date',
        'target_skill',
        'pre_notes',
        'goals',
        'rating',
        'notes',
        'post_notes',
        'what_worked',
        'improvements',
        'status'
    ];

    protected $casts = [
        'session_date' => 'date',
    ];
    
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
