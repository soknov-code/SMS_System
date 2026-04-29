<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherAttendance extends Model
{
    use HasFactory;

    // កំណត់ឈ្មោះ Table ឱ្យច្បាស់លាស់ (ការពារ Laravel ហៅខុស)
    protected $table = 'teacher_attendances';

    // អនុញ្ញាតឱ្យបញ្ជូលទិន្នន័យទៅក្នុង Column ទាំងនេះ
    protected $fillable = [
        'teacher_id',
        'date',
        'status',
        'time_in',
        'note'
    ];

    // បង្កើតទំនាក់ទំនង (Relationship) ទៅកាន់តារាងគ្រូ (teachers)
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}