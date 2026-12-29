<?php

namespace Database\Factories;

use App\Enums\PersonColour;
use App\Enums\Role;
use App\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Person>
 */
class PersonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->firstName(),
            'role' => Role::Adult,
            'colour' => fake()->unique()->randomElement(PersonColour::cases()),
        ];
    }

    /**
     * Give them a colour that nobody saved so far has.
     */
    public function inFreeColour(): static
    {
        return $this->state(fn (array $attributes): array => ['colour' => PersonColour::firstFree(Person::takenColours())]);
    }
}
