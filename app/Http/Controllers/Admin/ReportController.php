<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\ParentModel;
use App\Models\Progress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Dompdf;
use Dompdf\Options;

class ReportController extends Controller
{
    public function index()
    {
        // Stats Cards
        $totalSessions = Progress::count();
        $activeTeachers = Teacher::count();
        $totalStudents = Student::count();
        $avgRating = Progress::avg('rating');

        // Weekly Sessions (Last 8 weeks)
        $weeklyData = $this->getWeeklyData();

        // Rating Distribution
        $ratingDistribution = [
            '5' => Progress::where('rating', 5)->count(),
            '4' => Progress::where('rating', 4)->count(),
            '3' => Progress::where('rating', 3)->count(),
            '2' => Progress::where('rating', 2)->count(),
            '1' => Progress::where('rating', 1)->count(),
        ];

        // Top Teachers - with student count
        $topTeachers = Teacher::withCount('students')
            ->withCount(['progress' => function ($query) {
                $query->where('status', 'completed');
            }])
            ->having('progress_count', '>', 0)
            ->orderBy('progress_count', 'desc')
            ->limit(5)
            ->get();

        // Quick Stats (Monthly)
        $sessionsThisMonth = Progress::whereMonth('session_date', now()->month)->count();
        $lastMonthSessions = Progress::whereMonth('session_date', now()->subMonth()->month)->count();
        $sessionsGrowth = $lastMonthSessions > 0 ? round((($sessionsThisMonth - $lastMonthSessions) / $lastMonthSessions) * 100, 1) : 0;

        $newStudentsThisMonth = Student::whereMonth('created_at', now()->month)->count();
        $lastMonthStudents = Student::whereMonth('created_at', now()->subMonth()->month)->count();
        $studentsGrowth = $lastMonthStudents > 0 ? round((($newStudentsThisMonth - $lastMonthStudents) / $lastMonthStudents) * 100, 1) : 0;

        // Students for PDF dropdown
        $students = Student::with('teacher')->get();

        return view('admin.reports.index', compact(
            'totalSessions',
            'activeTeachers',
            'totalStudents',
            'avgRating',
            'weeklyData',
            'ratingDistribution',
            'topTeachers',
            'sessionsThisMonth',
            'sessionsGrowth',
            'newStudentsThisMonth',
            'studentsGrowth',
            'students'
        ));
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

        // Use DomPDF directly with options
        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('isPhpEnabled', true);
        $options->set('defaultMediaType', 'screen');
        $options->set('dpi', 96);
        $options->set('enableFontSubsetting', true);

        $dompdf = new Dompdf($options);
        $html = view('admin.reports.pdf', $data)->render();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'progress_report_' . $student->student_code . '.pdf';

        // Open pdf first
        return $dompdf->stream($filename, ['Attachment' => 0]);
    }

    private function getWeeklyData()
    {
        $data = [];
        for ($i = 7; $i >= 0; $i--) {
            $start = now()->subWeeks($i)->startOfWeek();
            $end = now()->subWeeks($i)->endOfWeek();
            $count = Progress::whereBetween('session_date', [$start, $end])->count();
            $data[] = [
                'label' => 'W' . (8 - $i),
                'count' => $count,
            ];
        }
        return $data;
    }

    public function exportFull(Request $request)
    {
        // Get date filters
        $fromDate = $request->from_date;
        $toDate = $request->to_date;

        // Build queries with date filters
        $sessionsQuery = Progress::where('status', 'completed');
        $studentsQuery = Student::query();
        $teachersQuery = Teacher::query();
        $parentsQuery = ParentModel::query();

        if ($fromDate) {
            $sessionsQuery->whereDate('session_date', '>=', $fromDate);
            $studentsQuery->whereDate('created_at', '>=', $fromDate);
            $teachersQuery->whereDate('created_at', '>=', $fromDate);
            $parentsQuery->whereDate('created_at', '>=', $fromDate);
        }
        if ($toDate) {
            $sessionsQuery->whereDate('session_date', '<=', $toDate);
            $studentsQuery->whereDate('created_at', '<=', $toDate);
            $teachersQuery->whereDate('created_at', '<=', $toDate);
            $parentsQuery->whereDate('created_at', '<=', $toDate);
        }

        // Get data with filters
        $totalTeachers = $teachersQuery->count();
        $totalStudents = $studentsQuery->count();
        $totalParents = $parentsQuery->count();
        $totalSessions = $sessionsQuery->count();
        $avgRating = $sessionsQuery->avg('rating');

        // Teacher Performance
        $teacherPerformance = Teacher::withCount('students')
            ->withCount(['progress' => function ($query) use ($fromDate, $toDate) {
                $query->where('status', 'completed');
                if ($fromDate) $query->whereDate('session_date', '>=', $fromDate);
                if ($toDate) $query->whereDate('session_date', '<=', $toDate);
            }])
            ->get()
            ->map(function ($teacher) use ($fromDate, $toDate) {
                $query = $teacher->progress()->where('status', 'completed');
                if ($fromDate) $query->whereDate('session_date', '>=', $fromDate);
                if ($toDate) $query->whereDate('session_date', '<=', $toDate);
                $avg = $query->avg('rating');
                return [
                    'name' => $teacher->name,
                    'students' => $teacher->students_count,
                    'sessions' => $teacher->progress_count,
                    'avg_rating' => $avg ? number_format($avg, 1) : '—',
                ];
            });

        // Student Overview
        $studentOverview = Student::with('teacher')
            ->withCount(['progress' => function ($query) use ($fromDate, $toDate) {
                $query->where('status', 'completed');
                if ($fromDate) $query->whereDate('session_date', '>=', $fromDate);
                if ($toDate) $query->whereDate('session_date', '<=', $toDate);
            }])
            ->get()
            ->map(function ($student) use ($fromDate, $toDate) {
                $query = $student->progress()->where('status', 'completed');
                if ($fromDate) $query->whereDate('session_date', '>=', $fromDate);
                if ($toDate) $query->whereDate('session_date', '<=', $toDate);
                $avg = $query->avg('rating');
                $lastSession = $query->orderBy('session_date', 'desc')->first();
                return [
                    'code' => $student->student_code,
                    'teacher' => $student->teacher->name ?? 'Unassigned',
                    'sessions' => $student->progress_count,
                    'avg_rating' => $avg ? number_format($avg, 1) : '—',
                    'last_session' => $lastSession ? date('M d, Y', strtotime($lastSession->session_date)) : '—',
                ];
            });

        // Parent Summary
        $parentSummary = ParentModel::with('student')->get()->map(function ($parent) {
            return [
                'name' => $parent->name,
                'email' => $parent->email,
                'child' => $parent->student->student_code ?? 'Unassigned',
            ];
        });

        // Session History
        $sessionHistory = Progress::with('student', 'teacher')
            ->where('status', 'completed')
            ->when($fromDate, function ($query) use ($fromDate) {
                return $query->whereDate('session_date', '>=', $fromDate);
            })
            ->when($toDate, function ($query) use ($toDate) {
                return $query->whereDate('session_date', '<=', $toDate);
            })
            ->orderBy('session_date', 'desc')
            ->limit(100)
            ->get()
            ->map(function ($session) {
                return [
                    'date' => date('M d, Y', strtotime($session->session_date)),
                    'student' => $session->student->student_code ?? '—',
                    'teacher' => $session->teacher->name ?? '—',
                    'target_skill' => $session->target_skill ?? '—',
                    'rating' => $session->rating ?? '—',
                    'notes' => $session->post_notes ?? $session->notes ?? '—',
                ];
            });

        $data = [
            'generated_at' => now()->format('F d, Y'),
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'totalTeachers' => $totalTeachers,
            'totalStudents' => $totalStudents,
            'totalParents' => $totalParents,
            'totalSessions' => $totalSessions,
            'avgRating' => $avgRating ? number_format($avgRating, 1) : '—',
            'teacherPerformance' => $teacherPerformance,
            'studentOverview' => $studentOverview,
            'parentSummary' => $parentSummary,
            'sessionHistory' => $sessionHistory,
        ];

        // Use DomPDF directly with options
        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('isPhpEnabled', true);
        $options->set('defaultMediaType', 'screen');
        $options->set('dpi', 96);
        $options->set('enableFontSubsetting', true);

        $dompdf = new Dompdf($options);
        $html = view('admin.reports.full-pdf', $data)->render();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'system_overview_report_' . now()->format('Y-m-d') . '.pdf';
        return $dompdf->stream($filename, ['Attachment' => 0]);
    }
}
