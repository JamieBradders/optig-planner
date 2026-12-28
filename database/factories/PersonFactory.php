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
        return $this->state(function (array $attributes): array {
            $taken = Person::query()->whereNotNull('colour')->pluck('colour');

            return ['colour' => collect(PersonColour::cases())->first(fn (PersonColour $colour): bool => ! $taken->contains($colour))];
        });
    }
}
