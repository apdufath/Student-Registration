<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Services\AttendanceStatsService;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(AttendanceStatsService $attendanceStats): View
    {
        $totalStudents = Student::count();
        $totalUsers = User::count();
        $newStudentsThisMonth = Student::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $recentRegistrations = Student::where('created_at', '>=', now()->subDays(7))->count();

        $recentStudents = Student::latest()->take(5)->get();
        $recentUsers = User::latest()->take(5)->get();

        $attendanceToday = $attendanceStats->forDate(now());

        return view('dashboard.index', compact(
            'totalStudents',
            'totalUsers',
            'newStudentsThisMonth',
            'recentRegistrations',
            'recentStudents',
            'recentUsers',
            'attendanceToday',
        ));
    }
}
