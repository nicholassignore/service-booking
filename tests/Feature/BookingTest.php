<?php

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;

test('a customer can book a service', function () {
    $customer = User::factory()->create();
    $service = Service::factory()->create(['price' => 4500]);

    $this->actingAs($customer)->post(route('bookings.store'), [
        'service_id' => $service->id,
        'scheduled_at' => now()->addDay()->toDateTimeString(),
        'address' => 'Hauptstr. 5',
        'payment_method' => 'cash',
        'price' => 1,
    ])->assertRedirect(route('dashboard'));

    $booking = Booking::sole();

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
