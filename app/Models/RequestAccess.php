<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestAccess extends Model
{
    use HasFactory;

    protected $table = 'request_access';

    protected $fillable = [
        'name',
        'email',
        'role',
        'child_name',
        'message',
        'status',
    ];
}
