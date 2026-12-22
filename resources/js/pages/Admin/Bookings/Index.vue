<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { formatDate, formatLabel, formatPrice } from '@/lib/format';
import { index } from '@/routes/admin/bookings';
import { update as updateStatus } from '@/routes/admin/bookings/status';
import type { AdminBooking } from '@/types/booking';

defineProps<{ bookings: AdminBooking[] }>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'All bookings', href: index() }] },
});

const statuses = [
    'pending',
    'confirmed',
    'in_progress',
    'completed',
    'cancelled',
];
const statusError = ref<string>();

function changeStatus(booking: AdminBooking, event: Event) {
    const select = event.target as HTMLSelectElement;
    statusError.value = undefined;

    router.patch(
        updateStatus(booking.id),
        { status: select.value },
        {
            preserveScroll: true,
            onError: (errors) => {
                statusError.value = errors.status;
                select.value = booking.status;
            },
        },
    );
}
</script>

<template>
    <Head title="All bookings" />

    <div class="p-4">
        <Heading title="All bookings" />

        <InputError class="mb-4" :message="statusError" />

        <p v-if="bookings.length === 0" class="text-muted-foreground">
            There are no bookings yet.
        </p>

        <div v-else class="overflow-x-auto rounded-lg border">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="border-b bg-muted/50">
                    <tr>
                        <th class="p-3 font-medium">Date</th>
                        <th class="p-3 font-medium">Service</th>
                        <th class="p-3 font-medium">Customer</th>
                        <th class="p-3 font-medium">Staff</th>
                        <th class="p-3 font-medium">Status</th>
                        <th class="p-3 text-right font-medium">Price</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="booking in bookings" :key="booking.id">
                        <td class="p-3">
                            {{ formatDate(booking.scheduled_at) }}
                        </td>
                        <td class="p-3">{{ booking.service.name }}</td>
                        <td class="p-3">{{ booking.customer.name }}</td>
                        <td class="p-3">
                            <template v-if="booking.assigned_staff">
                                {{ booking.assigned_staff.name }}
                            </template>
                            <span v-else class="text-muted-foreground">
                                Not assigned
                            </span>
                        </td>
                        <td class="p-3">
                            <select
                                :value="booking.status"
                                :aria-label="`Status of booking ${booking.id}`"
                                class="rounded-md border border-input bg-background px-2 py-1"
                                @change="changeStatus(booking, $event)"
                            >
                                <option
                                    v-for="status in statuses"
                                    :key="status"
                                    :value="status"
                                >
                                    {{ formatLabel(status) }}
                                </option>
                            </select>
                        </td>
                        <td class="p-3 text-right tabular-nums">
                            {{ formatPrice(booking.price) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
