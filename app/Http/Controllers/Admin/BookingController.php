<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBookingStaffRequest;
use App\Http\Requests\UpdateBookingStatusRequest;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    public function index(): Response
    {
        $bookings = Booking::with(['service:id,name', 'customer:id,name', 'assignedStaff:id,name'])
            ->orderBy('scheduled_at')
            ->get();

        $staff = User::select('id', 'name')->where('role', 'staff')->get();

        return Inertia::render('Admin/Bookings/Index', [
            'bookings' => $bookings,
            'staff' => $staff,
        ]);
    }

    public function updateStatus(UpdateBookingStatusRequest $request, Booking $booking): RedirectResponse
    {
        $booking->status = $request->validated('status');
        $booking->save();

        return back();
    }

    public function updateStaff(UpdateBookingStaffRequest $request, Booking $booking): RedirectResponse
    {
        $booking->assigned_staff_id = $request->validated('assigned_staff_id');
        $booking->save();

        return back();
    }
}
