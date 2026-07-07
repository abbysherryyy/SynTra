<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class ParentModel extends Authenticatable
{
    use HasFactory;

    protected $table = 'parents';

    protected $fillable = ['name', 'email', 'password', 'student_id', 'phone'];
    protected $hidden = ['password'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function routines()
    {
        return $this->hasMany(ParentPortalModel::class, 'parent_id');
    }
}
