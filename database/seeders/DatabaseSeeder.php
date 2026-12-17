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
        // All seeded users have the password "password".
        User::factory()->admin()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        User::factory()->create([
            'name' => 'Customer 1',
            'email' => 'customer1@example.com',
        ]);

        // A second known customer, for testing "can't see another user's order".
        User::factory()->create([
            'name' => 'Customer 2',
            'email' => 'customer2@example.com',
        ]);

        User::factory()->count(2)->create();

        $this->call(EventSeeder::class);
    }
}
