<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $eventTypes = [
            'view_package',
            'view_model',
            'shortlist_model',
            'download_model',
            'comment_model',
            'comment_package'
        ];
        
        $eventType = $this->faker->randomElement($eventTypes);
        $eventData = null;
        
        // Add specific event data based on event type
        switch ($eventType) {
            case 'download_model':
                $eventData = ['download_type' => $this->faker->randomElement(['details', 'portfolio', 'contact'])];
                break;
            case 'comment_model':
            case 'comment_package':
                $eventData = ['comment' => $this->faker->sentence()];
                break;
        }
        
        return [
            'recipient_id' => \App\Models\Recipient::factory(),
            'package_id' => \App\Models\Package::factory(),
            'model_id' => $this->faker->optional(0.8)->randomElement(\App\Models\Model::pluck('id')->toArray()),
            'event_type' => $eventType,
            'event_data' => $eventData,
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
            'created_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }

    /**
     * Create a package view event.
     */
    public function packageView(): static
    {
        return $this->state(fn (array $attributes) => [
            'event_type' => 'view_package',
            'model_id' => null,
            'event_data' => null,
        ]);
    }

    /**
     * Create a model view event.
     */
    public function modelView(): static
    {
        return $this->state(fn (array $attributes) => [
            'event_type' => 'view_model',
            'model_id' => \App\Models\Model::factory(),
            'event_data' => null,
        ]);
    }

    /**
     * Create a shortlist event.
     */
    public function shortlist(): static
    {
        return $this->state(fn (array $attributes) => [
            'event_type' => 'shortlist_model',
            'model_id' => \App\Models\Model::factory(),
            'event_data' => null,
        ]);
    }

    /**
     * Create a download event.
     */
    public function download(): static
    {
        return $this->state(fn (array $attributes) => [
            'event_type' => 'download_model',
            'model_id' => \App\Models\Model::factory(),
            'event_data' => ['download_type' => $this->faker->randomElement(['details', 'portfolio', 'contact'])],
        ]);
    }

    /**
     * Create a comment event.
     */
    public function comment(): static
    {
        $commentType = $this->faker->randomElement(['comment_model', 'comment_package']);
        
        return $this->state(fn (array $attributes) => [
            'event_type' => $commentType,
            'model_id' => $commentType === 'comment_model' ? \App\Models\Model::factory() : null,
            'event_data' => ['comment' => $this->faker->sentence()],
        ]);
    }
}
