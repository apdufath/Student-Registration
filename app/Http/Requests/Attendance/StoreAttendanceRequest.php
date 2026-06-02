<?php

namespace App\Http\Requests\Attendance;

use App\Enums\AttendanceStatus;
use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $studentCount = Student::count();

        return [
            'date' => ['required', 'date', 'before_or_equal:today'],
            'attendance' => ['required', 'array', 'size:'.$studentCount],
            'attendance.*' => ['required', Rule::enum(AttendanceStatus::class)],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('date')) {
            $this->merge([
                'date' => Carbon::parse($this->input('date'))->toDateString(),
            ]);
        }
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $expected = Student::pluck('id')->map(fn ($id) => (string) $id)->all();
            $submitted = array_map('strval', array_keys($this->input('attendance', [])));

            sort($expected);
            sort($submitted);

            if ($expected !== $submitted) {
                $validator->errors()->add('attendance', 'Attendance must be marked for every registered student.');
            }
        });
    }
}
