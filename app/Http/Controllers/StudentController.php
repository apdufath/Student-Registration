<?php

namespace App\Http\Controllers;

use App\Http\Requests\Student\StoreStudentRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Models\Student;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __construct(private ImageUploadService $imageUpload) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Student::class);

        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');
        $allowedSorts = ['name', 'email', 'phone', 'created_at'];

        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'created_at';
        }

        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'desc';
        }

        $query = Student::query();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $students = $query->orderBy($sort, $direction)->paginate(10)->withQueryString();

        return view('students.index', compact('students', 'sort', 'direction'));
    }

    public function search(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Student::class);

        $search = $request->get('q', '');

        $students = Student::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->limit(20)
            ->get()
            ->map(fn (Student $student) => [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'phone' => $student->phone,
                'address' => $student->address,
                'photo_url' => $student->photoUrl(),
                'created_at' => $student->created_at->format('M d, Y'),
                'edit_url' => auth()->user()->isAdmin() ? route('students.edit', $student) : null,
            ]);

        return response()->json(['data' => $students]);
    }

    public function create(): View
    {
        $this->authorize('create', Student::class);

        return view('students.create');
    }

    public function show(Student $student): View
    {
        $this->authorize('view', $student);

        $attendances = $student->attendances()
            ->with('recordedBy')
            ->latest('date')
            ->paginate(10, pageName: 'attendance_page');

        return view('students.show', compact('student', 'attendances'));
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $data = collect($request->safe()->except('photo'))->all();

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->imageUpload->store($request->file('photo'), 'students');
        }

        Student::create($data);

        return redirect()->route('students.index')
            ->with('toast', ['type' => 'success', 'message' => 'Student created successfully.']);
    }

    public function edit(Student $student): View
    {
        $this->authorize('update', $student);

        return view('students.edit', compact('student'));
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $data = collect($request->safe()->except('photo'))->all();

        if ($request->hasFile('photo')) {
            $this->imageUpload->delete($student->photo);
            $data['photo'] = $this->imageUpload->store($request->file('photo'), 'students');
        }

        $student->update($data);

        return redirect()->route('students.index')
            ->with('toast', ['type' => 'success', 'message' => 'Student updated successfully.']);
    }

    public function destroy(Student $student): RedirectResponse
    {
        $this->authorize('delete', $student);

        $this->imageUpload->delete($student->photo);
        $student->delete();

        return redirect()->route('students.index')
            ->with('toast', ['type' => 'success', 'message' => 'Student deleted successfully.']);
    }
}
