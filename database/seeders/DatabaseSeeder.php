<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'mail_address' => 'admin@gmail.com',
            'password' => bcrypt('12345678a@'),
            'role' => User::ROLE_ADMIN,
        ]);
    }
}
