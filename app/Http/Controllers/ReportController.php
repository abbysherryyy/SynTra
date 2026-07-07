<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Progress;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        $students = Student::with('teacher')->get();
        return view('reports.index', compact('students'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        $student = Student::with('teacher')->find($request->student_id);

        $query = Progress::where('student_id', $student->id);

        if ($request->filled('from_date')) {
            $query->whereDate('session_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('session_date', '<=', $request->to_date);
        }

        $progress = $query->orderBy('session_date', 'desc')->get();
        $totalSessions = $progress->count();
        $avgRating = $progress->avg('rating');

        $data = [
            'student' => $student,
            'progress' => $progress,
            'totalSessions' => $totalSessions,
            'avgRating' => $avgRating,
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'generated_at' => now()->format('F d, Y'),
        ];

        $pdf = Pdf::loadView('reports.pdf', $data);
        return $pdf->download('progress_report_' . $student->student_code . '.pdf');
    }
}
