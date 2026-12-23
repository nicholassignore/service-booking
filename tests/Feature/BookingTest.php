<?php

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('a customer can book a service', function () {
    $customer = User::factory()->create();
    $service = Service::factory()->create(['price' => 4500]);

    $respone = $this->actingAs($customer)->post(route('bookings.store'), [
        'service_id' => $service->id,
        'scheduled_at' => now()->addDay()->toDateTimeString(),
        'address' => 'Hauptstr. 5',
        'payment_method' => 'cash',
        'price' => 1,
    ]);

    $booking = Booking::sole();

    $respone->assertRedirect(route('bookings.show', $booking));
    expect($booking->customer_id)->toBe($customer->id);
    expect($booking->price)->toBe(4500);
});

test('a guest cannot book a service', function () {
    $service = Service::factory()->create();

    $this->post(route('bookings.store'), [
        'service_id' => $service->id,
        'scheduled_at' => now()->addDay()->toDateTimeString(),
        'address' => 'Hauptstr. 5',
        'payment_method' => 'cash',
        'price' => 1,
    ])->assertRedirect(route('login'));

    expect(Booking::count())->toBe(0);
});

test('a customer only sees their own bookings', function () {
    $customer = User::factory()->create();
    $other = User::factory()->create();

    Booking::factory()->count(2)->create(['customer_id' => $customer->id]);
    Booking::factory()->create(['customer_id' => $other->id]);

    $this->actingAs($customer)
        ->get(route('bookings.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('bookings', 2)
        );
});

test('a customer with no bookings sees an empty list', function () {
    $customer = User::factory()->create();
    Booking::factory()->create();

    $this->actingAs($customer)
        ->get(route('bookings.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('bookings', 0)
        );
});

test('a customer can view their own booking', function () {
    $customer = User::factory()->create();
    $booking = Booking::factory()->create(['customer_id' => $customer->id]);

    $this->actingAs($customer)
        ->get(route('bookings.show', $booking))
        ->assertOk();
});
