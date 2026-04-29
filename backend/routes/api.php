<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Models\Student;
use App\Models\ClassRoom; 
use App\Models\StudentAttendance;
use App\Models\Teacher;             
use App\Models\TeacherAttendance;   

/* ==========================================
   ១. ផ្ទាំងព័ត៌មាន (Dashboard)
   ========================================== */
Route::get('/dashboard-stats', function () {
    $today = date('Y-m-d');
    $totalStudents = Student::count();
    $presentToday = StudentAttendance::where('date', $today)->where('status', 'present')->count();

    return response()->json([
        'total_students' => $totalStudents,
        'total_classes' => ClassRoom::count(),
        'present_today' => $presentToday,
        'progress_percent' => $totalStudents > 0 ? round(($presentToday / $totalStudents) * 100) : 0,
        'chart_data' => [
            ['name' => 'សិស្សប្រុស', 'Students' => Student::whereIn('gender', ['Male', 'ប្រុស'])->count()],
            ['name' => 'សិស្សស្រី', 'Students' => Student::whereIn('gender', ['Female', 'ស្រី'])->count()],
        ],
        'recent_users' => Student::orderBy('id', 'desc')->take(5)->get()->map(function($s) {
            return [
                'id' => $s->student_code,
                'name' => trim($s->first_name . ' ' . $s->last_name),
                'role' => 'សិស្សថ្មី',
                'avatar_url' => $s->avatar ? asset('storage/' . $s->avatar) : null
            ];
        })
    ]);
});

/* ==========================================
   ២. គ្រប់គ្រងសិស្សទូទៅ (Students)
   ========================================== */
Route::prefix('students')->group(function () {
    Route::get('/', function (Request $request) {
        $students = Student::orderBy('id', 'desc')->get()->map(function ($s) {
            $s->avatar_url = $s->avatar ? asset('storage/' . $s->avatar) : null;
            $s->name = trim($s->first_name . ' ' . $s->last_name); 
            $s->full_name = $s->name;
            return $s;
        });
        return response()->json(['data' => $students]); 
    });

    // បន្ថែម / កែប្រែ / លុប សិស្ស (អាចប្រើរួមគ្នាជាមួយ Enrollment បាន)
});

/* ==========================================
   ៣. គ្រប់គ្រងការចុះឈ្មោះចូលរៀន (Enrollments)
   ========================================== */
Route::prefix('enrollments')->group(function () {
    Route::get('/', function () {
        $students = Student::orderBy('id', 'desc')->get()->map(function($s) {
            $s->avatar_url = $s->avatar ? asset('storage/' . $s->avatar) : null;
            $s->name = trim($s->first_name . ' ' . $s->last_name);
            return $s;
        });
        return response()->json($students);
    });

    Route::post('/', function (Request $request) {
        $validated = $request->validate([
            'id' => 'required|string|unique:students,student_code', 
            'name' => 'required|string',
            'gender' => 'required|string',
            'grade' => 'required|string',
            'age' => 'nullable|integer',
            'guardian' => 'nullable|string',
            'occupation' => 'nullable|string',
        ]);

        $nameParts = explode(' ', trim($validated['name']), 2);
        $student = Student::create([
            'student_code' => $validated['id'],
            'last_name' => $nameParts[0] ?? '',
            'first_name' => $nameParts[1] ?? '',
            'gender' => $validated['gender'],
            'grade' => $validated['grade'],
            'age' => $validated['age'],
            'guardian_name' => $validated['guardian'],
            'guardian_occupation' => $validated['occupation'],
            'date_of_birth' => '2000-01-01', 
        ]);
        return response()->json($student, 201);
    });

    Route::put('/{id}', function (Request $request, $id) {
        $student = Student::findOrFail($id);
        $validated = $request->validate([
            'id' => 'required|string|unique:students,student_code,'.$id,
            'name' => 'required|string',
            'gender' => 'required|string',
            'grade' => 'required|string',
            'age' => 'nullable|integer',
            'guardian' => 'nullable|string',
            'occupation' => 'nullable|string',
        ]);

        $nameParts = explode(' ', trim($validated['name']), 2);
        $student->update([
            'student_code' => $validated['id'],
            'last_name' => $nameParts[0] ?? '',
            'first_name' => $nameParts[1] ?? '',
            'gender' => $validated['gender'],
            'grade' => $validated['grade'],
            'age' => $validated['age'],
            'guardian_name' => $validated['guardian'],
            'guardian_occupation' => $validated['occupation'],
        ]);
        return response()->json($student, 200);
    });

    Route::delete('/{id}', function ($id) {
        $student = Student::findOrFail($id);
        if ($student->avatar) Storage::disk('public')->delete($student->avatar);
        $student->delete();
        return response()->json(['message' => 'លុបការចុះឈ្មោះជោគជ័យ']);
    });
});

/* ==========================================
   ៤. គ្រប់គ្រងវត្តមានសិស្ស (Student Attendances)
   ========================================== */
Route::prefix('students')->group(function () {
    
    // (ទុក Route GET '/' ដែលមានស្រាប់នៅដដែល)
    Route::get('/', function (Request $request) {
        $students = Student::orderBy('id', 'desc')->get()->map(function ($s) {
            $s->avatar_url = $s->avatar ? asset('storage/' . $s->avatar) : null;
            $s->name = trim($s->first_name . ' ' . $s->last_name); 
            $s->full_name = $s->name;
            return $s;
        });
        return response()->json(['data' => $students]); 
    });

    Route::post('/bulk-promote', function (Request $request) {
        $validated = $request->validate([
            'student_ids' => 'required|array',
            'new_grade' => 'required|string',
        ]);

        // ធ្វើការ Update ថ្នាក់ថ្មីដល់សិស្សទាំងអស់ដែលបានជ្រើសរើស
        Student::whereIn('id', $validated['student_ids'])->update(['grade' => $validated['new_grade']]);

        return response()->json(['message' => 'ឡើងថ្នាក់សិស្សបានជោគជ័យ!']);
    });

});
/* ==========================================
   ៥. គ្រប់គ្រងគ្រូបង្រៀន (Teachers)
   ========================================== */
Route::prefix('teachers')->group(function () {
    Route::post('/', function (Request $request) {
        $validated = $request->validate([
            'teacher_code' => 'required|string|unique:teachers,teacher_code',
            'name'         => 'required|string',
            'gender'       => 'required|string',
            'phone_number' => 'nullable|string',
        ]);
        return response()->json(Teacher::create($validated), 201);
    });
});

/* ==========================================
   ៦. គ្រប់គ្រងវត្តមានគ្រូ (Teacher Attendances)
   ========================================== */
Route::prefix('teacher-attendances')->group(function () {
    Route::get('/', function (Request $request) {
        $date = $request->query('date', date('Y-m-d'));
        
        $teachers = Teacher::all()->map(function ($teacher) use ($date) {
            $attendance = TeacherAttendance::where('teacher_id', $teacher->id)->where('date', $date)->first();
            return [
                'teacher_id' => $teacher->id,
                'teacher_code' => $teacher->teacher_code,
                'name' => $teacher->name,
                'gender' => $teacher->gender,
                'status' => $attendance ? $attendance->status : 'present',
                'time_in' => $attendance ? $attendance->time_in : '',
                'note' => $attendance ? $attendance->note : '',
            ];
        });

        return response()->json([
            'data' => $teachers->values(), 
            'summary' => [
                'total' => $teachers->count(),
                'present' => $teachers->where('status', 'present')->count(),
                'absent' => $teachers->where('status', 'absent')->count(),
                'permission' => $teachers->where('status', 'permission')->count(),
                'late' => $teachers->where('status', 'late')->count(),
            ]
        ]);
    });

    Route::post('/bulk-save', function (Request $request) {
        $records = $request->input('records');
        $date = $request->input('date');

        foreach ($records as $record) {
            TeacherAttendance::updateOrCreate(
                ['teacher_id' => $record['teacher_id'], 'date' => $date], 
                ['status' => $record['status'], 'time_in' => $record['time_in'] ?? null, 'note' => $record['note'] ?? null]
            );
        }
        return response()->json(['message' => 'រក្សាទុកវត្តមានគ្រូបានជោគជ័យ!']);
    });
});

/* ==========================================
   គ្រប់គ្រងថ្នាក់រៀន (ClassRooms) - បន្ថែមចូលវិញ
   ========================================== */
Route::prefix('classes')->group(function () {
    Route::get('/', function () {
        $classes = ClassRoom::all()->map(function ($class) {
            $studentCount = Student::where('grade', $class->class_name)->count();
            return [
                'id' => $class->id,
                'class_name' => $class->class_name,
                'grade_level' => $class->grade_level,
                'room_number' => $class->room_number,
                'capacity' => $class->capacity,
                'students_count' => $studentCount, 
                'created_at' => $class->created_at,
            ];
        });
        return response()->json($classes);
    });

    Route::post('/', function (Request $request) {
        $validated = $request->validate([
            'class_name' => 'required|string',
            'grade_level' => 'required|string',
            'room_number' => 'nullable|string',
            'capacity' => 'nullable|integer',
        ]);
        return response()->json(ClassRoom::create($validated), 201);
    });

    Route::put('/{id}', function (Request $request, $id) {
        $class = ClassRoom::findOrFail($id);
        $validated = $request->validate([
            'class_name' => 'required|string',
            'grade_level' => 'required|string',
            'room_number' => 'nullable|string',
            'capacity' => 'nullable|integer',
        ]);
        $class->update($validated);
        return response()->json($class, 200);
    });

    Route::delete('/{id}', function ($id) {
        ClassRoom::destroy($id);
        return response()->json(['message' => 'លុបថ្នាក់រៀនជោគជ័យ']);
    });
});