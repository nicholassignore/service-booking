<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { formatDate, formatLabel, formatPrice } from '@/lib/format';
import { create, index, show } from '@/routes/bookings';
import type { Booking } from '@/types/booking';

defineProps<{ bookings: Booking[] }>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'My bookings', href: index() }] },
});
</script>

<template>
    <Head title="My bookings" />

    <div class="p-4">
        <div class="flex items-start justify-between gap-4">
            <Heading title="My bookings" />
            <Button as-child>
                <Link :href="create()">Book a service</Link>
            </Button>
        </div>

        <p v-if="bookings.length === 0" class="text-muted-foreground">
            You have no bookings yet.
        </p>

        <ul v-else class="divide-y rounded-lg border">
            <li v-for="booking in bookings" :key="booking.id">
                <Link
                    :href="show(booking.id)"
                    class="flex items-center justify-between gap-4 p-4 hover:bg-muted/50"
                >
                    <div class="min-w-0">
                        <p class="font-medium">{{ booking.service.name }}</p>
                        <p class="text-sm text-muted-foreground">
                            {{ formatDate(booking.scheduled_at) }}
                        </p>
                        <p class="truncate text-sm text-muted-foreground">
                            {{ booking.address }}
                        </p>
                    </div>
                    <div class="flex shrink-0 flex-col items-end gap-2">
                        <Badge variant="secondary">
                            {{ formatLabel(booking.status) }}
                        </Badge>
                        <span class="tabular-nums">
                            {{ formatPrice(booking.price) }}
                        </span>
                    </div>
                </Link>
            </li>
        </ul>
    </div>
</template>
