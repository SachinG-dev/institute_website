<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Hardcoded master admin credentials (in production use database)
        if ($request->username === 'admin' && $request->password === 'admin123') {
            session(['admin' => true]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['msg' => 'Invalid admin credentials.']);
    }

    public function showStudentLogin()
    {
        return view('auth.student-login');
    }

    public function studentLogin(Request $request)
    {
        $request->validate([
            'enrollment_number' => 'required',
            'date_of_birth' => 'required|date',
        ]);

        $student = Student::where('enrollment_number', $request->enrollment_number)
            ->where('date_of_birth', $request->date_of_birth)
            ->where('is_active', true)
            ->first();

        if ($student) {
            session(['student_id' => $student->id, 'student' => $student->name]);
            return redirect()->route('student.dashboard');
        }

        return back()->withErrors(['msg' => 'Invalid enrollment number or date of birth.']);
    }

    public function logout()
    {
        session()->forget(['admin', 'student_id', 'student']);
        return redirect('/');
    }
}
