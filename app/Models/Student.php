<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['student_code', 'avatar', 'teacher_id', 'created_at_date'];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function activeSchedule()
    {
        return $this->hasOne(Schedule::class)->where('is_active', true);
    }

    public function progress()
    {
        return $this->hasMany(Progress::class);
    }

    public function parent()
    {
        return $this->hasOne(ParentModel::class);
    }

    public function parentRoutines()
    {
        return $this->hasMany(ParentPortalModel::class);
    }
}
