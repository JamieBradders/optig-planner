<?php

use App\Models\User;

dataset('pages', ['today', 'calendar', 'chores', 'lists', 'family']);

test('a visitor is sent to sign in', function (string $page) {
    User::factory()->create();

    $this->get("/{$page}")->assertRedirect(route('login'));
})->with('pages');

test('someone signed in can open every page', function (string $page) {
    $this->actingAs(User::factory()->create())
        ->get("/{$page}")
        ->assertOk()
        ->assertInertia(fn ($inertia) => $inertia->component($page));
})->with('pages');

test('the front page leads to Today for someone signed in', function () {
    $this->actingAs(User::factory()->create())
        ->get('/')
        ->assertRedirect('/today');
});

test('the front page leads a visitor to sign in', function () {
    User::factory()->create();

    $this->followingRedirects()
        ->get('/')
        ->assertOk()
        ->assertInertia(fn ($inertia) => $inertia->component('auth/login'));
});
