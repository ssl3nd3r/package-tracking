<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all recipients to create events for
        $recipients = \App\Models\Recipient::all();
        
        foreach ($recipients as $recipient) {
            // Create package view event for viewed/completed recipients
            if (in_array($recipient->status, ['viewed', 'completed'])) {
                \App\Models\Event::factory()
                    ->packageView()
                    ->create([
                        'recipient_id' => $recipient->id,
                        'package_id' => $recipient->package_id,
                        'created_at' => $recipient->viewed_at ?? $recipient->sent_at,
                    ]);
            }

            // Create model view events (2-5 per recipient)
            $modelViewCount = rand(2, 5);
            \App\Models\Event::factory()
                ->count($modelViewCount)
                ->modelView()
                ->create([
                    'recipient_id' => $recipient->id,
                    'package_id' => $recipient->package_id,
                ]);

            // Create shortlist events (1-3 per recipient)
            $shortlistCount = rand(1, 3);
            \App\Models\Event::factory()
                ->count($shortlistCount)
                ->shortlist()
                ->create([
                    'recipient_id' => $recipient->id,
                    'package_id' => $recipient->package_id,
                ]);

            // Create download events (1-2 per recipient)
            $downloadCount = rand(1, 2);
            \App\Models\Event::factory()
                ->count($downloadCount)
                ->download()
                ->create([
                    'recipient_id' => $recipient->id,
                    'package_id' => $recipient->package_id,
                ]);

            // Create comment events (0-2 per recipient)
            $commentCount = rand(0, 2);
            if ($commentCount > 0) {
                \App\Models\Event::factory()
                    ->count($commentCount)
                    ->comment()
                    ->create([
                        'recipient_id' => $recipient->id,
                        'package_id' => $recipient->package_id,
                    ]);
            }
        }

        // Create additional random events
        \App\Models\Event::factory()
            ->count(200)
            ->create();

        $totalEvents = \App\Models\Event::count();
        $this->command->info("Created {$totalEvents} events");
    }
}
