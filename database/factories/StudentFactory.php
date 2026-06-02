<?php

namespace Database\Factories;

use App\Models\Student;
use Database\Data\SomalilandStudents;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    protected $model = Student::class;

    private static int $sequenceIndex = 0;

    public function definition(): array
    {
        $records = SomalilandStudents::records();
        $record = $records[self::$sequenceIndex % count($records)];
        self::$sequenceIndex++;

        return $record;
    }

    public function somaliland(): static
    {
        return $this->state(function () {
            $records = SomalilandStudents::records();
            $record = $records[self::$sequenceIndex % count($records)];
            self::$sequenceIndex++;

            return $record;
        });
    }

    public static function resetSequence(): void
    {
        self::$sequenceIndex = 0;
    }
}
