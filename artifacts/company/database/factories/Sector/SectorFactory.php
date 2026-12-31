<?php

namespace Ugarit\Artifacts\Company\Database\Factories\Sector;

use Heritage\Database\Eloquent\Factories\Factory;
use Heritage\Support\Str;
use Ugarit\Artifacts\Company\Models\Sector\Sector;

/**
 * Factory for generating Sector model instances.
 *
 * @extends Factory<Sector>
 */
class SectorFactory extends Factory
{
    /**
     * The model that this factory corresponds to.
     *
     * @var class-string<Sector>
     */
    protected $model = Sector::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // A unique, URL-friendly identifier.
            'slug' => 'sector-' . Str::lower((string) Str::uuid()),

            // Whether the sector is enabled/visible by default.
            'active' => true,
        ];
    }
}
