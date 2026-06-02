<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Factories\StudentFactory;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        StudentFactory::resetSequence();

        User::factory()->create([
            'name' => 'Abdifatah',
            'email' => 'abdifatah@gmail.com',
            'password' => 'abdi@1234',
            'role' => User::ROLE_ADMIN,
        ]);

        User::factory()->create([
            'name' => 'Nuur',
            'email' => 'nuur@gmail.com',
            'password' => 'nuur@123',
            'role' => User::ROLE_GUEST,
        ]);

        $this->call(StudentSeeder::class);
    }
}
