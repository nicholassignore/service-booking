<?php

use App\Models\Booking;
use App\Models\User;

test('a guest gets redirected to login', function () {
    $this->get(route('admin.bookings.index'))->assertRedirect(route('login'));
});

test('a customer cannot open the admin area', function () {
    $customer = User::factory()->create();
    $this->actingAs($customer)->get(route('admin.bookings.index'))->assertForbidden();
});

test('an admin can open the admin area', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin)->get(route('admin.bookings.index'))->assertOk();
});

test('an admin can see the bookings of all customers', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    Booking::factory()->count(3)->create();
    $this->actingAs($admin)->get(route('admin.bookings.index'))
        ->assertInertia(fn ($page) => $page->has('bookings', 3));
});
