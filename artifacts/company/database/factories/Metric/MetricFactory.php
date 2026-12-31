<?php

namespace Ugarit\Artifacts\Company\Database\Factories\Metric;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Company\Models\Metric\Metric;
use Ugarit\Artifacts\Company\Models\Statistic\Statistic;

/**
 * Factory for generating Metric model instances.
 *
 * @extends Factory<Metric>
 */
class MetricFactory extends Factory
{
    /**
     * The model that this factory corresponds to.
     *
     * @var class-string<Metric>
     */
    protected $model = Metric::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Polymorphic relation — independent, nullable by default in tests.
            'metricable_id'   => null,
            'metricable_type' => null,

            // Direct relation to the owning Statistic.
            'statistic_id' => Statistic::factory(),

            // Whether the metric is enabled/visible by default.
            'active' => true,
        ];
    }
}
