<?php

// app/Http/Controllers/StudentController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // Show registration form
    public function create()
    {
        return view('student.register');
    }

    // Handle registration
    public function store(Request $request)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'register_number' => 'required|unique:students',
            'email' => 'required|email|unique:students',
            'department' => 'required|string',
            'semester' => 'required|string',
        ]);

        Student::create([
            'student_name' => $request->student_name,
            'register_number' => $request->register_number,
            'email' => $request->email,
            'department' => $request->department,
            'semester' => $request->semester,
            'status' => 'Pending', // default pending
        ]);

        return redirect()->back()->with('message', 'Registration submitted. Await HOD verification.');
    }
}
