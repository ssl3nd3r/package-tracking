<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Download>
 */
class DownloadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'recipient_id' => \App\Models\Recipient::factory(),
            'package_id' => \App\Models\Package::factory(),
            'model_id' => \App\Models\Model::factory(),
            'download_type' => $this->faker->randomElement(['details', 'portfolio', 'contact']),
            'created_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }

    /**
     * Create a details download.
     */
    public function details(): static
    {
        return $this->state(fn (array $attributes) => [
            'download_type' => 'details',
        ]);
    }

    /**
     * Create a portfolio download.
     */
    public function portfolio(): static
    {
        return $this->state(fn (array $attributes) => [
            'download_type' => 'portfolio',
        ]);
    }

    /**
     * Create a contact download.
     */
    public function contact(): static
    {
        return $this->state(fn (array $attributes) => [
            'download_type' => 'contact',
        ]);
    }
}
