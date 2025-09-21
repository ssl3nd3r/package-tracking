<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating minimal test data...');

        // Create a test user (or use existing one)
        $user = \App\Models\User::firstOrCreate(
            ['email' => 'booker@test.com'],
            [
                'name' => 'Test Booker',
                'password' => bcrypt('password'),
            ]
        );

        // Create 5 active models
        $models = \App\Models\Model::factory()
            ->count(5)
            ->active()
            ->create();

        // Create a test package
        $package = \App\Models\Package::factory()->create([
            'title' => 'Test Fashion Package',
            'description' => 'A curated selection of fashion models for testing',
            'booker_id' => $user->id,
            'status' => 'sent',
        ]);

        // Create package version
        \App\Models\PackageVersion::create([
            'package_id' => $package->id,
            'version_number' => 1,
            'title' => $package->title,
            'description' => $package->description,
        ]);

        // Add models to package
        foreach ($models as $index => $model) {
            \App\Models\PackageModel::create([
                'package_id' => $package->id,
                'model_id' => $model->id,
                'version_number' => 1,
                'sort_order' => $index + 1,
            ]);
        }

        // Create test recipients
        $recipients = \App\Models\Recipient::factory()
            ->count(3)
            ->create([
                'package_id' => $package->id,
            ]);

        // Create test events for each recipient
        foreach ($recipients as $recipient) {
            // Package view
            \App\Models\Event::factory()
                ->packageView()
                ->create([
                    'recipient_id' => $recipient->id,
                    'package_id' => $package->id,
                ]);

            // Model views
            foreach ($models->take(3) as $model) {
                \App\Models\Event::factory()
                    ->modelView()
                    ->create([
                        'recipient_id' => $recipient->id,
                        'package_id' => $package->id,
                        'model_id' => $model->id,
                    ]);
            }

            // Shortlists
            foreach ($models->take(2) as $model) {
                \App\Models\Event::factory()
                    ->shortlist()
                    ->create([
                        'recipient_id' => $recipient->id,
                        'package_id' => $package->id,
                        'model_id' => $model->id,
                    ]);
            }

            // Downloads
            foreach ($models->take(1) as $model) {
                \App\Models\Event::factory()
                    ->download()
                    ->create([
                        'recipient_id' => $recipient->id,
                        'package_id' => $package->id,
                        'model_id' => $model->id,
                    ]);
            }
        }

        $this->command->info('Test data created successfully!');
        $this->command->info("Package ID: {$package->id}");
        $this->command->info("Test API endpoints with this package data");
    }
}
