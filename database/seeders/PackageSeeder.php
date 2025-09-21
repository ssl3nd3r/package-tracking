<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 20 draft packages
        \App\Models\Package::factory()
            ->count(20)
            ->draft()
            ->create();

        // Create 15 sent packages
        \App\Models\Package::factory()
            ->count(15)
            ->sent()
            ->create();

        // Create 5 archived packages
        \App\Models\Package::factory()
            ->count(5)
            ->archived()
            ->create();

        $this->command->info('Created 40 packages (20 draft, 15 sent, 5 archived)');
    }
}
