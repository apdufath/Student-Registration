<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Models\Attendance;
use App\Models\Student;
use Carbon\CarbonInterface;

class AttendanceStatsService
{
    /**
     * @return array{
     *     present: int,
     *     absent: int,
     *     late: int,
     *     excused: int,
     *     marked: int,
     *     total_students: int,
     *     rate: float
     * }
     */
    public function forDate(CarbonInterface $date): array
    {
        $totalStudents = Student::count();

        $counts = Attendance::query()
            ->whereDate('date', $date)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $present = (int) ($counts[AttendanceStatus::Present->value] ?? 0);
        $absent = (int) ($counts[AttendanceStatus::Absent->value] ?? 0);
        $late = (int) ($counts[AttendanceStatus::Late->value] ?? 0);
        $excused = (int) ($counts[AttendanceStatus::Excused->value] ?? 0);
        $marked = $present + $absent + $late + $excused;

        $rate = $totalStudents > 0
            ? round((($present + $late) / $totalStudents) * 100, 1)
            : 0.0;

        return [
            'present' => $present,
            'absent' => $absent,
            'late' => $late,
            'excused' => $excused,
            'marked' => $marked,
            'total_students' => $totalStudents,
            'rate' => $rate,
        ];
    }
}
