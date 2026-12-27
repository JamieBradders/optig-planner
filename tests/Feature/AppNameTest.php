<?php

use App\Models\User;

// Every address leads to setup until there is an account.
beforeEach(fn () => User::factory()->create());

test('the app calls itself OptiGo Planner', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('OptiGo Planner</title>', escape: false)
        ->assertInertia(fn ($page) => $page->where('name', 'OptiGo Planner'));
});
