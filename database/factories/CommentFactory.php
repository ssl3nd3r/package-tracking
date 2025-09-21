<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $commentTypes = [
            'Great portfolio!',
            'Perfect for our campaign',
            'Love the look',
            'Excellent experience',
            'Professional and reliable',
            'Would love to work with them',
            'Perfect fit for our brand',
            'Amazing talent',
            'Highly recommended',
            'Great communication',
            'Very professional',
            'Perfect for our needs',
            'Outstanding work',
            'Excellent choice',
            'Love their style'
        ];
        
        return [
            'recipient_id' => \App\Models\Recipient::factory(),
            'package_id' => \App\Models\Package::factory(),
            'model_id' => $this->faker->optional(0.7)->randomElement(\App\Models\Model::pluck('id')->toArray()),
            'comment' => $this->faker->randomElement($commentTypes),
        ];
    }

    /**
     * Create a comment on a model.
     */
    public function onModel(): static
    {
        return $this->state(fn (array $attributes) => [
            'model_id' => \App\Models\Model::factory(),
        ]);
    }

    /**
     * Create a comment on a package.
     */
    public function onPackage(): static
    {
        return $this->state(fn (array $attributes) => [
            'model_id' => null,
        ]);
    }
}
