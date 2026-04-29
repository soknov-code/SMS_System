<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_code', 'first_name', 'last_name', 'gender', 'date_of_birth', 
        'phone_number', 'address', 'avatar', 'status', 'grade', 'age', 
        'guardian_name', 'guardian_occupation'
    ];

    public function attendances() {
        return $this->hasMany(StudentAttendance::class, 'student_id');
    }
}