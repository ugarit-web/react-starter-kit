<?php

namespace Ugarit\Artifacts\Company\Database\Factories\Sector;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Company\Models\Sector\Sector;
use Ugarit\Artifacts\Company\Models\Sector\SectorTranslation;
use Ugarit\Artifacts\Company\Models\Locale;

/**
 * Factory for generating SectorTranslation model instances.
 *
 * @extends Factory<SectorTranslation>
 */
class SectorTranslationFactory extends Factory
{
    /**
     * The model that this factory corresponds to.
     *
     * @var class-string<SectorTranslation>
     */
    protected $model = SectorTranslation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Localized display name of the sector.
            'name' => $this->faker->name(),

            // Related sector instance.
            'sector_id' => Sector::factory(),

            // Locale representing the language of this translation.
            'locale_id' => Locale::factory(),
        ];
    }
}
