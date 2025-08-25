<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Movie;
use App\Models\Order;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // FIX: Create a test user for authentication/testing
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // FIX: Ensured factories are called in the correct order to avoid relationship issues.
        Customer::factory()->count(10)->create();
        Movie::factory()->count(10)->create();
        Order::factory()->count(10)->create();
    }
}
