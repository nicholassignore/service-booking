<?php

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
