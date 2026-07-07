<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\RequestAccess;
use Illuminate\Http\Request;

class RequestAccessController extends Controller
{
    public function showForm()
    {
        return view('auth.request-access');
    }

    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'role' => 'required|in:teacher,therapist,parent',
            'child_name' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:1000',
        ]);

        RequestAccess::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'child_name' => $request->child_name,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return redirect()->route('request-access.success')
            ->with('success', 'Your access request has been submitted! An administrator will review it shortly.');
    }

    public function success()
    {
        return view('auth.request-success');
    }
}
