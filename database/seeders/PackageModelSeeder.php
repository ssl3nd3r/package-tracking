<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PackageModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating package-model relationships and versions...');

        $packages = \App\Models\Package::all();
        $models = \App\Models\Model::where('status', 'active')->get();

        foreach ($packages as $package) {
            // Create package version
            \App\Models\PackageVersion::create([
                'package_id' => $package->id,
                'version_number' => 1,
                'title' => $package->title,
                'description' => $package->description,
            ]);

            // Add 3-8 models to each package
            $modelCount = rand(3, 8);
            $selectedModels = $models->random($modelCount);

            foreach ($selectedModels as $index => $model) {
                \App\Models\PackageModel::create([
                    'package_id' => $package->id,
                    'model_id' => $model->id,
                    'version_number' => 1,
                    'sort_order' => $index + 1,
                ]);
            }

            // Create additional versions for some packages (simulating updates)
            if (rand(0, 1)) {
                $this->createPackageUpdate($package, $selectedModels);
            }
        }

        $this->command->info('Package-model relationships and versions created');
    }

    private function createPackageUpdate($package, $currentModels): void
    {
        $versionNumber = 2;
        
        // Create new version
        \App\Models\PackageVersion::create([
            'package_id' => $package->id,
            'version_number' => $versionNumber,
            'title' => $package->title . ' (Updated)',
            'description' => $package->description . ' - Updated with new models.',
        ]);

        // Add some new models and keep some existing ones
        $models = \App\Models\Model::where('status', 'active')->get();
        $newModels = $models->random(rand(2, 5));
        $mixedModels = $currentModels->take(rand(2, 4))->concat($newModels)->unique();

        foreach ($mixedModels as $index => $model) {
            \App\Models\PackageModel::create([
                'package_id' => $package->id,
                'model_id' => $model->id,
                'version_number' => $versionNumber,
                'sort_order' => $index + 1,
            ]);
        }
    }
}
