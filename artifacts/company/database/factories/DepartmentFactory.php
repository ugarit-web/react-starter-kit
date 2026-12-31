<?php

namespace Ugarit\Artifacts\Company\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Company\Models\Branch;
use Ugarit\Artifacts\Company\Models\Department;

/**
 * Factory for generating Department model instances, each under a branch.
 *
 * @extends Factory<Department>
 */
class DepartmentFactory extends Factory
{
    /**
     * The model that this factory corresponds to.
     *
     * @var class-string<Department>
     */
    protected $model = Department::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'branch_id' => Branch::factory(),
            'slug' => $this->faker->unique()->slug(),
            'name' => $this->faker->jobTitle(),
            'active' => true,
        ];
    }
}
