<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('Starting test database seeding...');

        // Create users first (bookers)
        $this->command->info('Creating users...');
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create additional bookers
        User::factory(10)->create();

        // Seed models
        $this->call(ModelSeeder::class);

        // Seed packages
        $this->call(PackageSeeder::class);

        // Create package-model relationships and versions
        $this->call(PackageModelSeeder::class);

        // Seed recipients
        $this->call(RecipientSeeder::class);

        // Seed events
        $this->call(EventSeeder::class);

        // Create some comments and shortlists
        $this->createCommentsAndShortlists();

        $this->command->info('Test database seeding completed!');
    }

    private function createCommentsAndShortlists(): void
    {
        $this->command->info('Creating comments and shortlists...');

        // Create comments
        \App\Models\Comment::factory()
            ->count(100)
            ->create();

        // Create shortlists
        \App\Models\Shortlist::factory()
            ->count(150)
            ->create();

        // Create downloads
        \App\Models\Download::factory()
            ->count(200)
            ->create();

        $this->command->info('Created comments, shortlists, and downloads');
    }
}
