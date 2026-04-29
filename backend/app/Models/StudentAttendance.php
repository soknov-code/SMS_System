<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentAttendance extends Model
{
    use HasFactory;
    protected $table = 'student_attendances';
    protected $fillable = ['student_id', 'date', 'status', 'note'];

    public function student() {
        return $this->belongsTo(Student::class, 'student_id');
    }
}