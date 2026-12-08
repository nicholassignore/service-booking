<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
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
        $service = Service::find($validated['service_id']);

        $request->user()->bookings()->create([
            ...$validated,
            'price' => $service->price,
        ]);

        return to_route('dashboard');
    }
}
