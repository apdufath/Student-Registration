<?php

namespace App\Services;

use App\Models\Attendance;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceSyncService
{
    /**
     * @param  array<int|string, string>  $entries
     */
    public function syncForDate(string $date, array $entries, int $recordedById): void
    {
        $normalizedDate = $this->normalizeDate($date);

        DB::transaction(function () use ($normalizedDate, $entries, $recordedById) {
            foreach ($entries as $studentId => $status) {
                $this->upsertRecord(
                    (int) $studentId,
                    $normalizedDate,
                    (string) $status,
                    $recordedById
                );
            }
        });
    }

    public function normalizeDate(string $date): string
    {
        return Carbon::parse($date)->toDateString();
    }

    private function upsertRecord(int $studentId, string $date, string $status, int $recordedById): void
    {
        $attendance = Attendance::query()
            ->where('student_id', $studentId)
            ->whereDate('date', $date)
            ->lockForUpdate()
            ->first();

        if ($attendance) {
            $attendance->update([
                'status' => $status,
                'recorded_by' => $recordedById,
            ]);

            return;
        }

        Attendance::query()->create([
            'student_id' => $studentId,
            'date' => $date,
            'status' => $status,
            'recorded_by' => $recordedById,
        ]);
    }
}
