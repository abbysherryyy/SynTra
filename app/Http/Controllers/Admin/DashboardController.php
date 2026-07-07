<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\ParentModel;
use App\Models\Progress;
use App\Models\RequestAccess;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Stats cards
        $totalTeachers = Teacher::count();
        $totalStudents = Student::count();
        $totalParents = ParentModel::count();
        $totalSessions = Progress::count();

        // Get pending access requests count
        $pendingRequests = RequestAccess::where('status', 'pending')->count();

        // Sessions per week (last 4 weeks)
        $weeklyData = $this->getWeeklySessions();
        $weeklyLabels = $weeklyData['labels'];
        $weeklyCounts = $weeklyData['counts'];
        $totalWeeklySessions = $weeklyData['total'];
        $avgWeeklySessions = $weeklyData['average'];
        $growth = $weeklyData['growth'];

        return view('admin.dashboard', compact(
            'totalTeachers',
            'totalStudents',
            'totalParents',
            'totalSessions',
            'pendingRequests',
            'weeklyLabels',
            'weeklyCounts',
            'totalWeeklySessions',
            'avgWeeklySessions',
            'growth'
        ));
    }

    private function getWeeklySessions()
    {
        $labels = [];
        $counts = [];
        $total = 0;

        for ($i = 3; $i >= 0; $i--) {
            $start = now()->subWeeks($i)->startOfWeek();
            $end = now()->subWeeks($i)->endOfWeek();

            $count = Progress::whereBetween('session_date', [$start, $end])->count();

            $labels[] = 'Week ' . (4 - $i);
            $counts[] = $count;
            $total += $count;
        }

        $average = $total > 0 ? round($total / 4, 1) : 0;

        // Calculate growth (compare last week vs previous week)
        $growth = 0;
        if (count($counts) >= 2 && $counts[2] > 0) {
            $growth = round((($counts[3] - $counts[2]) / $counts[2]) * 100, 1);
        }

        return [
            'labels' => $labels,
            'counts' => $counts,
            'total' => $total,
            'average' => $average,
            'growth' => $growth,
        ];
    }
}
