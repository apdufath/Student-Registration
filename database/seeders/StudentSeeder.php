<?php

namespace Database\Seeders;

use App\Models\Student;
use Database\Data\SomalilandStudents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SomalilandStudents::records() as $record) {
            Student::query()->create($record);
        }
    }
}
