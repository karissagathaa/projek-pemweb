<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wish extends Model
{
    protected $fillable = [
        'guest_name',
        'message',
        'attendance_status'
    ];
}