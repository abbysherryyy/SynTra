<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RequestAccess;
use App\Models\User;
use App\Models\Teacher;
use App\Models\ParentModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RequestAccessController extends Controller
{
    public function index()
    {
        $filter = request('filter', 'pending');

        $query = RequestAccess::orderBy('created_at', 'desc');

        if ($filter === 'pending') {
            $query->where('status', 'pending');
        } elseif ($filter === 'approved') {
            $query->where('status', 'approved');
        } elseif ($filter === 'rejected') {
            $query->where('status', 'rejected');
        }

        $allRequests = $query->get();
        $pendingCount = RequestAccess::where('status', 'pending')->count();
        $pendingRequests = RequestAccess::where('status', 'pending')->orderBy('created_at', 'desc')->get();

        return view('admin.request-access.index', compact('pendingRequests', 'allRequests', 'pendingCount', 'filter'));
    }

    public function approve($id)
    {
        try {
            $request = RequestAccess::findOrFail($id);

            Log::info('=== APPROVING REQUEST ===');
            Log::info('Request data:', $request->toArray());

            // Check if user already exists
            $existingUser = User::where('email', $request->email)->first();
            if ($existingUser) {
                Log::warning('User already exists:', ['email' => $request->email]);
                return redirect()->route('admin.request-access.index')
                    ->with('error', "User with email {$request->email} already exists!");
            }

            $defaultPassword = 'password123';

            // Create user account
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($defaultPassword),
                'role' => $request->role,
                'email_verified_at' => now(),
            ]);

            Log::info('User created successfully:', ['user_id' => $user->id, 'email' => $user->email]);

            // Create role-specific record
            if ($request->role === 'teacher') {
                Teacher::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'user_id' => $user->id,
                    'password' => Hash::make($defaultPassword),
                ]);
                Log::info('Teacher record created');
            } elseif ($request->role === 'parent') {
                $student = null;
                if ($request->child_name) {
                    $student = \App\Models\Student::where('student_code', $request->child_name)
                        ->orWhere('name', $request->child_name)
                        ->first();
                }

                ParentModel::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'user_id' => $user->id,
                    'student_id' => $student->id ?? null,
                    'password' => Hash::make($defaultPassword),
                ]);
                Log::info('Parent record created');
            }

            // Update request status
            $request->status = 'approved';
            $request->save();
            Log::info('Request status updated to approved');

            // Send approval email
            try {
                Mail::send('emails.request-approved', [
                    'request' => $request,
                    'email' => $request->email,
                    'password' => $defaultPassword,
                ], function ($message) use ($request) {
                    $message->to($request->email)
                            ->subject('Your SynTra Account Has Been Approved!');
                });
                Log::info('Approval email sent to: ' . $request->email);
            } catch (\Exception $e) {
                Log::error('Failed to send approval email: ' . $e->getMessage());
            }

            return redirect()->route('admin.request-access.index')
                ->with('success', "Access request for {$request->name} approved! Account created with password: {$defaultPassword}");

        } catch (\Exception $e) {
            Log::error('Approval failed:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->route('admin.request-access.index')
                ->with('error', 'Failed to approve request: ' . $e->getMessage());
        }
    }

    public function reject($id)
    {
        try {
            $request = RequestAccess::findOrFail($id);
            $request->status = 'rejected';
            $request->save();

            Log::info('Request rejected:', ['id' => $id, 'email' => $request->email]);

            // Send rejection email
            try {
                Mail::send('emails.request-rejected', ['request' => $request], function ($message) use ($request) {
                    $message->to($request->email)
                            ->subject('Your SynTra Access Request');
                });
                Log::info('Rejection email sent to: ' . $request->email);
            } catch (\Exception $e) {
                Log::error('Failed to send rejection email: ' . $e->getMessage());
            }

            return redirect()->route('admin.request-access.index')
                ->with('success', "Access request for {$request->name} rejected.");

        } catch (\Exception $e) {
            Log::error('Rejection failed:', ['error' => $e->getMessage()]);
            return redirect()->route('admin.request-access.index')
                ->with('error', 'Failed to reject request: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $request = RequestAccess::findOrFail($id);
            $request->delete();

            Log::info('Request deleted:', ['id' => $id]);

            return redirect()->route('admin.request-access.index')
                ->with('success', 'Request deleted successfully.');

        } catch (\Exception $e) {
            Log::error('Delete failed:', ['error' => $e->getMessage()]);
            return redirect()->route('admin.request-access.index')
                ->with('error', 'Failed to delete request: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $request = RequestAccess::findOrFail($id);
        return view('admin.request-access.show', compact('request'));
    }
}
