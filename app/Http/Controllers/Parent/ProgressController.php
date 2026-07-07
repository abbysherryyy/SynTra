<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Progress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Dompdf\Dompdf;
use Dompdf\Options;

class ProgressController extends Controller
{
    public function index()
    {
        // Get the parent's student
        $student = Auth::guard('parent')->user()->student;

        if (!$student) {
            return redirect()->route('parent.dashboard')->with('error', 'No student assigned to your account.');
        }

        $progress = Progress::where('student_id', $student->id)
            ->orderBy('session_date', 'desc')
            ->get();

        $totalSessions = $progress->count();
        $avgRating = $progress->avg('rating');

        return view('parent.progress', compact('student', 'progress', 'totalSessions', 'avgRating'));
    }

    public function generate()
    {
        // Get the parent's student
        $student = Auth::guard('parent')->user()->student;

        if (!$student) {
            return redirect()->route('parent.dashboard')->with('error', 'No student assigned to your account.');
        }

        $progress = Progress::where('student_id', $student->id)
            ->orderBy('session_date', 'desc')
            ->get();

        $totalSessions = $progress->count();
        $avgRating = $progress->avg('rating');
        $lastSession = $progress->first();

        $data = [
            'student' => $student,
            'progress' => $progress,
            'totalSessions' => $totalSessions,
            'avgRating' => $avgRating,
            'lastSession' => $lastSession,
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
        $html = view('parent.pdf-report', $data)->render();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'progress_report_' . $student->student_code . '.pdf';
        return $dompdf->stream($filename, ['Attachment' => 0]);
    }
}
