<?php

namespace Database\Seeders;

use App\Enums\PersonColour;
use App\Enums\Role;
use App\Models\Family;
use App\Models\Person;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * The family in the design pictures. Everyone who signs in has the password "password".
 */
class TaylorFamilySeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Family::factory()->create();

        $this->add('Sam', Role::Adult, PersonColour::Sky, '1984-05-14');
        $this->add('Priya', Role::Adult, PersonColour::Pink, '1986-01-23');
        $this->add('Nora', Role::Teenager, PersonColour::Purple, '2012-09-02');
        $this->add('Theo', Role::Child, PersonColour::Orange, '2019-01-08');
    }

    /**
     * Add someone, with an account unless they are a child.
     */
    private function add(string $name, Role $role, PersonColour $colour, string $birthday): void
    {
        $user = $role === Role::Child ? null : User::factory()->create([
            'name' => $name,
            'email' => Str::lower($name).'@example.com',
        ]);

        Person::factory()->create(['user_id' => $user?->id, ...compact('name', 'role', 'colour', 'birthday')]);
    }
}
