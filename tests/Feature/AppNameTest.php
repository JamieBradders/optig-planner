<?php

test('the app calls itself OptiGo Planner', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('OptiGo Planner</title>', escape: false)
        ->assertInertia(fn ($page) => $page->where('name', 'OptiGo Planner'));
});
