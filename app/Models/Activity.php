<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'icon', 'duration', 'order_position', 'schedule_id'];

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
}
