<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    // អនុញ្ញាតឱ្យ React អាចបញ្ជូនទិន្នន័យចូល Column ទាំងនេះបាន
    protected $fillable = [
        'teacher_code',
        'name',
        'gender',
        'phone_number'
    ];
}