<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'password' => 'required|string',
            'role' => 'required|in:student,hod',
            'department' => 'nullable|required_if:role,hod|string',
            //'department' => 'required|string',
        ]);

        $credentials = [
            'name' => $request->name,
            'password' => $request->password,
            'role' => $request->role,
            //'department' => $request->department,
        ];

        //Add department check for HOD
        if ($request->role === 'hod') {
            $credentials['department'] = $request->department;
        }

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            //echo 'hi'; die;
        //if (Auth::attempt(['email' => $credentials['name'], 'password' => $credentials['password']])) {
            //var_dump($request['name'], $request['department'], $request['role'], $request['password']); die;

        //if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return $this->redirectBasedOnRole($request->role);
        }

        //var_dump($request['name'], $request['department'], $request['role'], $request['password']); die;

        throw ValidationException::withMessages([
            'name' => ['Invalid credentials.'],
        ]);
    }

    protected function redirectBasedOnRole($role)
    {
        return match($role) {
            'student' => redirect()->intended('/student/dashboard'),
            'hod' => redirect()->intended('/hod/dashboard'),
            default => redirect('/home'),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}