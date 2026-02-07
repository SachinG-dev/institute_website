<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $students = Student::all();
        return view('admin.dashboard', compact('students'));
    }

    public function createStudent()
    {
        return view('admin.create-student');
    }

    public function storeStudent(Request $request)
    {
        $request->validate([
            'enrollment_number' => 'required|unique:students',
            'name' => 'required|string',
            'email' => 'required|email|unique:students',
            'date_of_birth' => 'required|date',
            'program' => 'nullable|string',
        ]);

        Student::create($request->all());
        return redirect()->route('admin.dashboard')->with('success', 'Student added successfully.');
    }

    public function editStudent($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.edit-student', compact('student'));
    }

    public function updateStudent(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'enrollment_number' => 'required|unique:students,enrollment_number,' . $id,
            'name' => 'required|string',
            'email' => 'required|email|unique:students,email,' . $id,
            'date_of_birth' => 'required|date',
            'program' => 'nullable|string',
        ]);

        $student->update($request->all());
        return redirect()->route('admin.dashboard')->with('success', 'Student updated successfully.');
    }

    public function deleteStudent($id)
    {
        Student::destroy($id);
        return redirect()->route('admin.dashboard')->with('success', 'Student deleted successfully.');
    }
}
