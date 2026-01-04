<?php

// app/Http/Controllers/HODController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;

class HODController extends Controller
{
    // Show pending students in HOD's department
    public function index()
    {
        // Assuming HOD's department is stored in session or user table.
        // For demo, let's say HOD logs in and their department is 'Computer Science'
        // In real app: $hodDepartment = Auth::user()->department;

        $hodDepartment = 'Computer Science'; // Replace with actual logic

        $pendingStudents = Student::where('department', $hodDepartment)
                                  ->where('status', 'Pending')
                                  ->get();

        return view('hod.dashboard', compact('pendingStudents'));
    }
}
