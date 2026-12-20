<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Dr. Aisyah (Admin)', 'password' => 'password', 'is_admin' => true, 'email_verified_at' => now()],
        );

        $this->call([
            BusinessHourSeeder::class,
            ServiceSeeder::class,
            BlockedDateSeeder::class,
            BookingSeeder::class,
        ]);
    }
}
