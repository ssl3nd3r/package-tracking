<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Recipient>
 */
class RecipientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = $this->faker->randomElement(['pending', 'viewed', 'completed']);
        $sentAt = $this->faker->dateTimeBetween('-30 days', 'now');
        $viewedAt = null;
        
        if (in_array($status, ['viewed', 'completed'])) {
            $viewedAt = $this->faker->dateTimeBetween($sentAt, 'now');
        }
        
        return [
            'package_id' => \App\Models\Package::factory(),
            'user_id' => $this->faker->optional(0.3)->randomElement(\App\Models\User::pluck('id')->toArray()),
            'email' => $this->faker->unique()->safeEmail(),
            'name' => $this->faker->name(),
            'sent_at' => $sentAt,
            'viewed_at' => $viewedAt,
            'status' => $status,
        ];
    }

    /**
     * Indicate that the recipient is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'viewed_at' => null,
        ]);
    }

    /**
     * Indicate that the recipient has viewed the package.
     */
    public function viewed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'viewed',
            'viewed_at' => $this->faker->dateTimeBetween($attributes['sent_at'] ?? now()->subDays(7), 'now'),
        ]);
    }

    /**
     * Indicate that the recipient has completed the package.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'viewed_at' => $this->faker->dateTimeBetween($attributes['sent_at'] ?? now()->subDays(7), 'now'),
        ]);
    }
}
