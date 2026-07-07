<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLibrary extends Model
{
    use HasFactory;

    protected $table = 'activity_library';

    protected $fillable = [
        'name',
        'icon',
        'category',
        'duration',
        'is_custom',
        'teacher_id'
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
