<?php

use App\Models\User;

test('a customer cannot see the admin bookings panel', function () {
    $this->actingAs(User::factory()->create(['role' => 'customer']))
        ->get('/manage')
        ->assertForbidden();
});

test('an admin can see the admin bookings panel', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->get('/manage')
        ->assertOk();
});
