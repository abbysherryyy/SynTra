<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'student_id', 'is_active'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class)->orderBy('order_position');
    }
}
