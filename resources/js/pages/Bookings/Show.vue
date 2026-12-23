<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import Heading from '@/components/Heading.vue';
import { formatDate, formatLabel, formatPrice } from '@/lib/format';
import { index } from '@/routes/bookings';
import type { BookingDetails } from '@/types/booking';

const props = defineProps<{ booking: BookingDetails }>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'My bookings', href: index() },
            { title: 'Details', href: '#' },
        ],
    },
});

const rows = computed(() => [
    ['Date', formatDate(props.booking.scheduled_at)],
    ['Address', props.booking.address],
    ['Status', formatLabel(props.booking.status)],
    ['Price', formatPrice(props.booking.price)],
    ['Payment method', formatLabel(props.booking.payment_method)],
    ['Payment status', formatLabel(props.booking.payment_status)],
    ['Notes', props.booking.notes ?? 'None'],
]);
</script>

<template>
    <Head :title="booking.service.name" />

    <div class="max-w-2xl p-4">
        <Heading
            :title="booking.service.name"
            :description="`Booking ${booking.id}`"
        />

        <dl class="divide-y rounded-lg border">
            <div
                v-for="[label, value] in rows"
                :key="label"
                class="grid gap-1 p-4 sm:grid-cols-3"
            >
                <dt class="text-sm text-muted-foreground">{{ label }}</dt>
                <dd class="whitespace-pre-line sm:col-span-2">{{ value }}</dd>
            </div>
        </dl>
    </div>
</template>
