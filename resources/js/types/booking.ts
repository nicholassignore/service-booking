export type Booking = {
    id: number;
    scheduled_at: string;
    address: string;
    status: string;
    price: number;
    payment_method: string;
    service: { id: number; name: string };
};

export type BookingDetails = Booking & {
    notes: string | null;
    payment_status: string;
};

export type AdminBooking = BookingDetails & {
    customer: { id: number; name: string };
    assigned_staff: { id: number; name: string } | null;
};
