<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // ចាំបាច់សម្រាប់រៀបចំ File រូបភាព

class StudentController extends Controller
{
    /**
     * ១. ទាញយកបញ្ជីឈ្មោះសិស្សទាំងអស់មកបង្ហាញ
     */
    public function index()
    {
        // ទាញទិន្នន័យសិស្ស ដោយរៀបតាមអ្នកបញ្ចូលក្រោយគេនៅមុខគេ (latest)
        $students = Student::latest()->get()->map(function ($student) {
            // បង្កើត URL ពេញលេញសម្រាប់រូបភាព ដើម្បីឱ្យ React ស្រួលទាញយកទៅបង្ហាញ
            if ($student->avatar) {
                $student->avatar_url = asset('storage/' . $student->avatar);
            } else {
                $student->avatar_url = null; // ករណីគ្មានរូបតំណាង
            }
            return $student;
        });

        return response()->json([
            'success' => true,
            'message' => 'ទាញយកទិន្នន័យសិស្សជោគជ័យ',
            'data' => $students
        ], 200);
    }

    /**
     * ២. រក្សាទុកព័ត៌មានសិស្សថ្មី (បូករួមទាំងរូបភាព)
     */
    public function store(Request $request)
    {
        // ត្រួតពិនិត្យលក្ខខណ្ឌទិន្នន័យ
        $validated = $request->validate([
            'student_code'  => 'required|unique:students,student_code',
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'gender'        => 'required|string|max:50',
            'date_of_birth' => 'required|date',
            'phone_number'  => 'nullable|string|max:20',
            'address'       => 'nullable|string',
            'avatar'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // កំណត់ទំហំរូបមិនឱ្យលើស 2MB
        ]);

        // ឆែកមើលថាតើមានការ Upload រូបភាពមកដែរឬទេ?
        if ($request->hasFile('avatar')) {
            // រក្សាទុករូបភាពទៅក្នុង Folder: storage/app/public/avatars
            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $path; // ភ្ជាប់ទីតាំងរូបភាពទៅក្នុង array ដើម្បី Save ចូល Database
        }

        // បង្កើតទិន្នន័យចូល Database
        $student = Student::create($validated);

        // បង្កើត URL ត្រឡប់ទៅឱ្យ React វិញភ្លាមៗ
        if ($student->avatar) {
            $student->avatar_url = asset('storage/' . $student->avatar);
        }

        return response()->json([
            'success' => true,
            'message' => 'បន្ថែមសិស្សជោគជ័យ!',
            'data' => $student
        ], 201);
    }

    /**
     * ៣. មើលព័ត៌មានសិស្សម្នាក់លម្អិត
     */
    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'រកមិនឃើញសិស្សនេះទេ'], 404);
        }

        if ($student->avatar) {
            $student->avatar_url = asset('storage/' . $student->avatar);
        }

        return response()->json(['success' => true, 'data' => $student], 200);
    }

    /**
     * ៤. លុបទិន្នន័យសិស្ស
     */
    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'រកមិនឃើញសិស្សនេះទេ'], 404);
        }

        // លុបរូបភាពពីក្នុង Folder វិញ ប្រសិនបើមាន
        if ($student->avatar) {
            Storage::disk('public')->delete($student->avatar);
        }

        $student->delete();

        return response()->json([
            'success' => true,
            'message' => 'លុបព័ត៌មានសិស្សជោគជ័យ!'
        ], 200);
    }
}