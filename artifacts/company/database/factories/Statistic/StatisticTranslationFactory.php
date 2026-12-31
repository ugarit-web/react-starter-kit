<?php

namespace Ugarit\Artifacts\Company\Database\Factories\Statistic;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Company\Models\Statistic\Statistic;
use Ugarit\Artifacts\Company\Models\Statistic\StatisticTranslation;
use Ugarit\Artifacts\Company\Models\Locale;

/**
 * Factory for generating StatisticTranslation model instances.
 *
 * @extends Factory<StatisticTranslation>
 */
class StatisticTranslationFactory extends Factory
{
    /**
     * The model that this factory corresponds to.
     *
     * @var class-string<StatisticTranslation>
     */
    protected $model = StatisticTranslation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Localized display name of the statistic.
            'name' => $this->faker->name(),

            // Related statistic instance.
            'statistic_id' => Statistic::factory(),

            // Locale representing the language of this translation.
            'locale_id' => Locale::factory(),
        ];
    }
}
