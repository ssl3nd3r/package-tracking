<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RecipientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get sent packages to create recipients for
        $sentPackages = \App\Models\Package::where('status', 'sent')->get();
        
        foreach ($sentPackages as $package) {
            // Create 3-8 recipients per sent package
            $recipientCount = rand(3, 8);
            
            \App\Models\Recipient::factory()
                ->count($recipientCount)
                ->create([
                    'package_id' => $package->id,
                ]);
        }

        // Create some recipients for draft packages (for testing)
        $draftPackages = \App\Models\Package::where('status', 'draft')->take(5)->get();
        
        foreach ($draftPackages as $package) {
            \App\Models\Recipient::factory()
                ->count(rand(1, 3))
                ->pending()
                ->create([
                    'package_id' => $package->id,
                ]);
        }

        $totalRecipients = \App\Models\Recipient::count();
        $this->command->info("Created {$totalRecipients} recipients");
    }
}
