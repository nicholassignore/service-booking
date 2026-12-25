<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    public function index(Request $request): Response
    {
        $bookings = $request
            ->user()
            ->bookings()
            ->select('id', 'scheduled_at', 'address', 'status', 'price', 'payment_method', 'service_id')
            ->with('service:id,name')
            ->orderBy('scheduled_at')
            ->get();

        return Inertia::render('Bookings/Index', [
            'bookings' => $bookings,
        ]);
    }

    public function create(): Response
    {
        $services = Service::where('is_active', true)
            ->select('id', 'name', 'price')
            ->get();

        return Inertia::render('Bookings/Create', [
            'services' => $services,
        ]);
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $service = Service::findOrFail($request->integer('service_id'));

        $booking = $request->user()->bookings()->create([
            ...$validated,
            'price' => $service->price,
        ]);

        return to_route('bookings.show', $booking);
    }

    public function show(Booking $booking): Response
    {
        Gate::authorize('view', $booking);

        $booking->load('service:id,name');

        return Inertia::render('Bookings/Show',
            [
                'booking' => $booking,
            ]);
    }
}
