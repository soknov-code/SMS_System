<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // ១. ផ្ទៀងផ្ទាត់ទិន្នន័យដែល React បានបញ្ជូនមក
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // ២. ស្វែងរក User តាមរយៈ Email
        $user = User::where('email', $request->email)->first();

        // ៣. ឆែកមើលថាតើរក User ឃើញឬអត់ ហើយលេខសម្ងាត់ត្រូវឬអត់?
        if (!$user || !Hash::check($request->password, $user->password)) {
            // បើខុស បញ្ជូន Status 401 (Unauthorized) ទៅ React វិញ
            return response()->json([
                'message' => 'អ៊ីមែល ឬលេខសម្ងាត់មិនត្រឹមត្រូវទេ!'
            ], 401); 
        }

        // ៤. បើត្រឹមត្រូវ បង្កើត Token ថ្មីតាមរយៈ Laravel Sanctum
        $token = $user->createToken('sms-auth-token')->plainTextToken;

        // ៥. បញ្ជូន Token និងទិន្នន័យ User ទៅឱ្យ React វិញ
        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role ?? 'User', // បើមាន field role ក្នុង DB
            ]
        ], 200);
    }
}