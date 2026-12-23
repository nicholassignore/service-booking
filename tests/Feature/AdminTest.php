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

test('an admin can change the status of a booking', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $booking = Booking::factory()->create();

    $this->actingAs($admin)
        ->patch(route('admin.bookings.status.update', $booking), [
            'status' => 'confirmed',
        ])
        ->assertRedirect();

    expect($booking->fresh()->status)->toBe('confirmed');
});

test('an admin cannot send an invalid status', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $booking = Booking::factory()->create();

    $this->actingAs($admin)
        ->patch(route('admin.bookings.status.update', $booking), [
            'status' => 'banana',
        ])
        ->assertSessionHasErrors('status');

    expect($booking->fresh()->status)->toBe('pending');
});

test('an admin can assign a staff member to a booking', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $booking = Booking::factory()->create();
    $staff = User::factory()->create(['role' => 'staff']);

    $this->actingAs($admin)
        ->patch(route('admin.bookings.staff.update', $booking), [
            'assigned_staff_id' => $staff->id,
        ])
        ->assertRedirect();

    expect($booking->fresh()->assigned_staff_id)->toBe($staff->id);
});
