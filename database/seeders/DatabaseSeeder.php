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
            'name' => 'Hanna',
            'email' => 'hanna@gmail.com',
            'password' => 'hanna@123',
            'role' => User::ROLE_ADMIN,
        ]);

        User::factory()->create([
            'name' => 'System Administrator',
            'email' => 'admin@studentreg.test',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
        ]);

        User::factory()->create([
            'name' => 'Abdifatah',
            'email' => 'abdifatah@gmail.com',
            'password' => 'abdi@1234',
            'role' => User::ROLE_GUEST,
        ]);

        User::factory()->create([
            'name' => 'Guest User',
            'email' => 'guest@studentreg.test',
            'password' => 'password',
            'role' => User::ROLE_GUEST,
        ]);

        User::factory(3)->create(['role' => User::ROLE_GUEST]);

        $this->call(StudentSeeder::class);
    }
}
