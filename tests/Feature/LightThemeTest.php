<?php

use App\Models\User;

test('a device set to dark is still sent the light theme', function () {
    $this->withUnencryptedCookie('appearance', 'dark')
        ->get(route('login'))
        ->assertOk()
        ->assertDontSee('class="dark"', escape: false)
        ->assertDontSee('prefers-color-scheme', escape: false);
});

test('there is no theme switcher', function () {
    $this->actingAs(User::factory()->create())
        ->get('/settings/appearance')
        ->assertNotFound();
});
