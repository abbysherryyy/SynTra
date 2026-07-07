<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentPortalModel extends Model
{
    use HasFactory;

    protected $table = 'parent_portals';

    protected $fillable = [
        'student_id',
        'parent_id',
        'activity_name',
        'instructions',
        'due_date',
        'is_completed',
        'completed_date',
        'teacher_id'
    ];

    protected $casts = [
        'due_date' => 'date',
        'completed_date' => 'date',
        'is_completed' => 'boolean',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function parent()
    {
        return $this->belongsTo(ParentModel::class, 'parent_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
