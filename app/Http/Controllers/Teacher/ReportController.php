<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Progress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Dompdf\Dompdf;
use Dompdf\Options;

class ReportController extends Controller
{
    public function index()
    {
        // Get students for this teacher
        $students = Student::where('teacher_id', Auth::id())->get();

        // Stats
        $totalStudents = $students->count();
        $sessionsThisMonth = Progress::where('teacher_id', Auth::id())
            ->whereMonth('session_date', now()->month)
            ->count();
        $avgRating = Progress::where('teacher_id', Auth::id())->avg('rating');

        // Student progress data
        $studentProgress = [];
        foreach ($students as $student) {
            $progress = $student->progress;
            $studentProgress[] = [
                'student' => $student,
                'sessions' => $progress->count(),
                'avg_rating' => $progress->avg('rating'),
                'last_session' => $progress->max('session_date'),
            ];
        }

        return view('teacher.reports', compact('students', 'totalStudents', 'sessionsThisMonth', 'avgRating', 'studentProgress'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        $student = Student::with('teacher')->find($request->student_id);

        // Make sure the student belongs to this teacher
        if ($student->teacher_id != Auth::id()) {
            abort(403, 'Unauthorized access to this student\'s data.');
        }

        $query = Progress::where('student_id', $student->id)->where('teacher_id', Auth::id());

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

        // ✅ Use DomPDF directly with options
        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('isPhpEnabled', true);
        $options->set('defaultMediaType', 'screen');
        $options->set('dpi', 96);
        $options->set('enableFontSubsetting', true);

        $dompdf = new Dompdf($options);
        $html = view('reports.pdf', $data)->render();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'progress_report_' . $student->student_code . '.pdf';
        return $dompdf->stream($filename, ['Attachment' => 0]);
    }
}
