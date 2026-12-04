<?php

namespace App\Http\Controllers;

use App\Models\Service;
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
}
