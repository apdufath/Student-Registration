<?php

namespace App\Http\Controllers;

use App\Enums\AttendanceStatus;
use App\Http\Requests\Attendance\StoreAttendanceRequest;
use App\Models\Attendance;
use App\Models\Student;
use App\Services\AttendanceSyncService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class AttendanceController extends Controller
{
    public function __construct(private AttendanceSyncService $attendanceSync) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Attendance::class);

        $query = Attendance::query()
            ->with(['student', 'recordedBy'])
            ->latest('date')
            ->latest('id');

        if ($date = $request->get('date')) {
            $query->whereDate('date', $this->attendanceSync->normalizeDate($date));
        }

        if ($search = $request->get('search')) {
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            if (in_array($status, AttendanceStatus::values(), true)) {
                $query->where('status', $status);
            }
        }

        $records = $query->paginate(15)->withQueryString();

        return view('attendance.index', compact('records'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Attendance::class);

        $date = $this->attendanceSync->normalizeDate(
            $request->get('date', now()->toDateString())
        );

        $students = Student::query()->orderBy('name')->get();

        $existing = Attendance::query()
            ->whereDate('date', $date)
            ->get()
            ->mapWithKeys(fn (Attendance $record) => [$record->student_id => $record->status->value]);

        return view('attendance.create', compact('students', 'date', 'existing'));
    }

    public function store(StoreAttendanceRequest $request): RedirectResponse
    {
        $date = $this->attendanceSync->normalizeDate($request->validated('date'));
        $entries = $request->validated('attendance');

        try {
            $this->attendanceSync->syncForDate($date, $entries, $request->user()->id);
        } catch (QueryException $exception) {
            report($exception);

            return redirect()
                ->route('attendance.create', ['date' => $date])
                ->withInput()
                ->with('toast', [
                    'type' => 'error',
                    'message' => 'Attendance could not be saved because a duplicate record was detected. Please reload the page and try again.',
                ]);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('attendance.create', ['date' => $date])
                ->withInput()
                ->with('toast', [
                    'type' => 'error',
                    'message' => 'Something went wrong while saving attendance. Please try again.',
                ]);
        }

        return redirect()
            ->route('attendance.index', ['date' => $date])
            ->with('toast', [
                'type' => 'success',
                'message' => 'Attendance saved successfully for '.date('M d, Y', strtotime($date)).'.',
            ]);
    }
}
