<?php

namespace Database\Factories;

use App\Enums\FirstDayOfWeek;
use App\Models\Family;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Family>
 */
class FamilyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => Family::ONLY_ID,
            'name' => 'The Taylor family',
            'timezone' => 'Europe/London',
            'first_day_of_week' => FirstDayOfWeek::Monday,
        ];
    }

    /**
     * Indicate that setup was left after its first step.
     */
    public function unnamed(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => null,
            'timezone' => null,
            'first_day_of_week' => null,
        ]);
    }

    /**
     * Indicate that setup has reached its third step.
     */
    public function addingPeople(): static
    {
        return $this->state(fn (array $attributes) => ['people_to_add' => []]);
    }
}
