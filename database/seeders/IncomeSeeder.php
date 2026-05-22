<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Income;

class IncomeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Income::create([
            'amount' => 500000,
            'source' => 'gaji bulanan',
        ]);

        Income::create([
            'amount' => 30000,
            'source' => 'uang jajan freelance'
        ]);
    }
}
