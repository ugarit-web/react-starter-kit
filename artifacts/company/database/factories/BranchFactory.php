<?php

namespace Ugarit\Artifacts\Company\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Company\Models\Branch;

/**
 * Factory for generating Branch model instances.
 *
 * @extends Factory<Branch>
 */
class BranchFactory extends Factory
{
    /**
     * The model that this factory corresponds to.
     *
     * @var class-string<Branch>
     */
    protected $model = Branch::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Translatable name (automatically populated across active locales: ar, en)
            'name' => $this->faker->company(),

            // A unique, URL-friendly identifier.
            'slug' => $this->faker->unique()->slug(),

            // Whether the branch is enabled/visible by default.
            'active' => true,
        ];
    }
}
