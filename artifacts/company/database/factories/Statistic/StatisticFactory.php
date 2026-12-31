<?php

namespace Ugarit\Artifacts\Company\Database\Factories\Statistic;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Company\Models\Statistic\Statistic;

/**
 * Factory for generating Statistic model instances.
 *
 * @extends Factory<Statistic>
 */
class StatisticFactory extends Factory
{
    /**
     * The model that this factory corresponds to.
     *
     * @var class-string<Statistic>
     */
    protected $model = Statistic::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            // Statistic number
            'no' => $this->faker->unique()->numberBetween(1000, 999999),

            // A unique, URL-friendly identifier.
            'slug' => $this->faker->unique()->slug(),

            // Whether the statistic is enabled/visible by default.
            'active' => true,
        ];
    }
}
