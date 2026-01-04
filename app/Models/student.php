<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class student extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_name', 'register_number', 'email', 'department', 'semester', 'status'
    ];
}
