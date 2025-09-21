<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Package>
 */
class PackageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $packageTypes = [
            'Fashion Models',
            'Commercial Models',
            'Runway Models',
            'Editorial Models',
            'Fitness Models',
            'Lifestyle Models',
            'Beauty Models',
            'Petite Models',
            'Plus Size Models',
            'Mature Models'
        ];
        
        $seasons = ['Spring', 'Summer', 'Fall', 'Winter'];
        $year = now()->year;
        $season = $this->faker->randomElement($seasons);
        $type = $this->faker->randomElement($packageTypes);
        
        return [
            'title' => "{$season} {$year} {$type} Collection",
            'description' => $this->faker->paragraph(4),
            'booker_id' => \App\Models\User::factory(),
            'status' => $this->faker->randomElement(['draft', 'sent', 'archived']),
        ];
    }

    /**
     * Indicate that the package is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
        ]);
    }

    /**
     * Indicate that the package has been sent.
     */
    public function sent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'sent',
        ]);
    }

    /**
     * Indicate that the package is archived.
     */
    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'archived',
        ]);
    }
}
