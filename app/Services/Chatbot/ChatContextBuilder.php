<?php

namespace App\Services\Chatbot;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\User;
use App\Services\AttendanceStatsService;
use Illuminate\Support\Str;

class ChatContextBuilder
{
    public function __construct(private AttendanceStatsService $attendanceStats) {}

    public function build(User $user): string
    {
        $today = now()->toDateString();
        $stats = $this->attendanceStats->forDate(now());
        $totalStudents = Student::count();
        $totalUsers = User::count();
        $recentStudents = Student::query()->latest()->take(5)->get(['name', 'email', 'phone']);
        $recentAttendance = Attendance::query()
            ->with('student:id,name')
            ->whereDate('date', $today)
            ->latest('id')
            ->take(5)
            ->get();

        $lines = [
            'System: Student Registration Management System (Hargeisa, Somaliland).',
            "Current user: {$user->name} ({$user->role}).",
            "Total students: {$totalStudents}.",
            "Total users: {$totalUsers}.",
            "Today's attendance — Present: {$stats['present']}, Absent: {$stats['absent']}, Late: {$stats['late']}, Excused: {$stats['excused']}, Rate: {$stats['rate']}%.",
        ];

        if ($recentStudents->isNotEmpty()) {
            $lines[] = 'Recent students: '.$recentStudents->map(fn ($s) => "{$s->name} ({$s->email})")->implode('; ');
        }

        if ($recentAttendance->isNotEmpty()) {
            $lines[] = "Today's attendance sample: ".$recentAttendance->map(fn ($a) => "{$a->student->name}: {$a->status->value}")->implode('; ');
        }

        if ($user->isAdmin()) {
            $lines[] = 'Admin can: manage students, users, take attendance, view all records.';
        } else {
            $lines[] = 'Guest can: view and search students, view attendance records, use profile settings.';
        }

        return implode("\n", $lines);
    }

    public function searchStudents(string $query): string
    {
        $students = Student::query()
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%")
                    ->orWhere('phone', 'like', "%{$query}%");
            })
            ->limit(5)
            ->get(['name', 'email', 'phone', 'address']);

        if ($students->isEmpty()) {
            return "No students found matching \"{$query}\".";
        }

        return $students->map(fn ($s) => "- {$s->name} | {$s->email} | {$s->phone} | {$s->address}")->implode("\n");
    }
}
