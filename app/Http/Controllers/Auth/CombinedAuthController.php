<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\ParentModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CombinedAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.combined-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:teacher,parent,admin'
        ]);

        if ($request->role === 'teacher') {
            if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                $request->session()->regenerate();
                return redirect()->route('dashboard');
            }
        }

        if ($request->role === 'parent') {
            if (Auth::guard('parent')->attempt(['email' => $request->email, 'password' => $request->password])) {
                $request->session()->regenerate();
                return redirect()->route('parent.dashboard');
            }
        }

        if ($request->role === 'admin') {
        // Admin login - check if user exists and has admin role
        $admin = Teacher::where('email', $request->email)->where('role', 'admin')->first();
        if ($admin && Hash::check($request->password, $admin->password)) {
            Auth::login($admin);
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');  // ← NOW REDIRECTS TO ADMIN DASHBOARD
        }
    }

        return back()->withErrors([
            'email' => 'Invalid credentials for selected role.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        if (Auth::guard('parent')->check()) {
            Auth::guard('parent')->logout();
        } else {
            Auth::logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }


}
