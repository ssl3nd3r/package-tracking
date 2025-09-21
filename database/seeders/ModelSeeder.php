<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 50 active models
        \App\Models\Model::factory()
            ->count(50)
            ->active()
            ->create();

        // Create 10 inactive models
        \App\Models\Model::factory()
            ->count(10)
            ->inactive()
            ->create();

        $this->command->info('Created 60 models (50 active, 10 inactive)');
    }
}
