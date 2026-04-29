<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// នាំចូល Models របស់អ្នកនៅទីនេះ ប្រសិនបើអ្នកចង់ទាញទិន្នន័យពិតពី Database
// use App\Models\User;
// use App\Models\Student;
// use App\Models\Teacher;

class DashboardController extends Controller
{
    public function getStats()
    {
        // ១. ទិន្នន័យស្ថិតិទូទៅ (Stats)
        // ឧទាហរណ៍ការទាញទិន្នន័យពិត៖ $totalStudents = Student::count();
        $totalStudents = 1250;
        $totalTeachers = 45;
        $totalStaff = 15;
        $totalUsers = 60;
        $progressPercent = 85;

        // ២. ទិន្នន័យសម្រាប់តារាង (Bar Chart)
        $chartData = [
            [ 'name' => 'ប្រុស (Male)', '2023' => 400, '2024' => 450, '2025' => 500 ],
            [ 'name' => 'ស្រី (Female)', '2023' => 420, '2024' => 480, '2025' => 520 ],
            [ 'name' => 'ថ្នាក់ទី ១', '2023' => 120, '2024' => 130, '2025' => 150 ],
            [ 'name' => 'ថ្នាក់ទី ២', '2023' => 110, '2024' => 125, '2025' => 140 ],
            [ 'name' => 'ថ្នាក់ទី ៣', '2023' => 105, '2024' => 115, '2025' => 135 ],
            [ 'name' => 'ថ្នាក់ទី ៤', '2023' => 100, '2024' => 110, '2025' => 130 ],
            [ 'name' => 'ថ្នាក់ទី ៥', '2023' => 95,  '2024' => 105, '2025' => 125 ],
            [ 'name' => 'ថ្នាក់ទី ៦', '2023' => 90,  '2024' => 100, '2025' => 120 ],
        ];

        // ៣. ទិន្នន័យអ្នកប្រើប្រាស់ថ្មីៗ (Recent Users Table)
        // ឧទាហរណ៍ការទាញទិន្នន័យពិត៖ 
        // $recentUsers = User::orderBy('created_at', 'desc')->take(5)->get(['id', 'name', 'role']);
        $recentUsers = [
            [ 'id' => 1, 'name' => 'Sok Dara', 'role' => 'Admin' ],
            [ 'id' => 2, 'name' => 'Chan Tola', 'role' => 'Teacher' ],
            [ 'id' => 3, 'name' => 'Meas Nimol', 'role' => 'Teacher' ],
            [ 'id' => 4, 'name' => 'Keo Seyha', 'role' => 'Staff' ],
            [ 'id' => 5, 'name' => 'Choub Rom', 'role' => 'Staff' ],
        ];

        // ៤. បញ្ជូនទិន្នន័យទាំងអស់ត្រឡប់ទៅឱ្យ React វិញ (JSON Response)
        return response()->json([
            'total_students' => $totalStudents,
            'total_teachers' => $totalTeachers,
            'total_staff' => $totalStaff,
            'total_users' => $totalUsers,
            'progress_percent' => $progressPercent,
            'chart_data' => $chartData,
            'recent_users' => $recentUsers
        ]);
    }
}