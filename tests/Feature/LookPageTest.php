<?php

use App\Models\User;

// Every address leads to setup until there is an account.
beforeEach(fn () => User::factory()->create());

test('developers can see every shared control on one page', function () {
    $this->get('/look')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('look'));
});

test('a family never sees the page of shared controls', function () {
    app()->detectEnvironment(fn () => 'production');

    $this->get('/look')->assertNotFound();
});
