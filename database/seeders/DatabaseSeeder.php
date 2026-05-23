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

        User::factory()->create([
            'name' => 'Admin FinTrack',
            'email' => 'admin@fintrack.com',
            'password' => bcrypt('password123')
        ]);

        $this->call([
            IncomeSeeder::class,
            ExpenseSeeder::class,
        ]);        


    }
}
