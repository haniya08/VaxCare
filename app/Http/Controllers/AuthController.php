<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Parents;
use App\Models\Hospital;

class AuthController extends Controller
{
    // Show Login Page
    public function showLogin()
    {
        return view('auth.Login');
    }

    // Show Parent Registration Page
    public function showParentRegister()
    {
        return view('auth.parent-register');
    }

    // Show Hospital Registration Page
    public function showHospitalRegister()
    {
        return view('auth.hospital-register');
    }

    // Show Admin Registration Page
public function showAdminRegister()
{
    if (User::where('role', 'admin')->exists()) {
        return redirect('/login');
    }

    return view('auth.admin-register');
}

// Register First Admin
public function registerAdmin(Request $request)
{
    if (User::where('role', 'admin')->exists()) {
        abort(403, 'Admin registration is already closed.');
    }

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'admin',
    ]);

    Auth::login($user);

    return redirect('/admin/dashboard');
}

    // Register Parent
    public function registerParent(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'parent',
        ]);

        Parents::create([
            'user_id' => $user->id,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        Auth::login($user);

        return redirect('/parent/dashboard');
    }

    // Register Hospital
    public function registerHospital(Request $request)
    {
        $request->validate([
            'hospital_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'address' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->hospital_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'hospital',
        ]);

        Hospital::create([
            'user_id' => $user->id,
            'hospital_name' => $request->hospital_name,
            'address' => $request->address,
            'location' => $request->location,
            'phone' => $request->phone,
        ]);

        Auth::login($user);

        return redirect('/hospital/dashboard');
    }

    // Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:admin,parent,hospital',
        ]);

        if (Auth::attempt([
    'email' => $credentials['email'],
    'password' => $credentials['password'],
    'role' => $credentials['role'],
])) {

            $request->session()->regenerate();

            $role = Auth::user()->role;

            if ($role === 'admin') {
                return redirect('/admin/dashboard');
            }

            if ($role === 'parent') {
                return redirect('/parent/dashboard');
            }

            if ($role === 'hospital') {
                return redirect('/hospital/dashboard');
            }

            Auth::logout();

            return redirect('/login');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
