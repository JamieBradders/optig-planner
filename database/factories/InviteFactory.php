<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\Invite;
use App\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invite>
 */
class InviteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'person_id' => Person::factory()->inFreeColour()->state(['role' => Role::Teenager]),
            'sender_id' => Person::factory()->inFreeColour(),
            'email' => fake()->unique()->safeEmail(),
        ];
    }

    /**
     * Give the invite its link.
     */
    public function configure(): static
    {
        return $this->afterMaking(function (Invite $invite): void {
            $expiresAt = $invite->getAttributes()['expires_at'] ?? null;
            $invite->issueFrom($invite->sender);

            if ($expiresAt !== null) {
                $invite->expires_at = $expiresAt;
            }
        });
    }

    /**
     * Indicate that its 7 days have run out.
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes) => ['expires_at' => now()->subDay()]);
    }

    /**
     * Indicate that someone has joined with it.
     */
    public function used(): static
    {
        return $this->state(fn (array $attributes) => ['used_at' => now()]);
    }
}
