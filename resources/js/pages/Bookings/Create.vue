<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { formatPrice } from '@/lib/format';
import { create, index, store } from '@/routes/bookings';

defineProps<{ services: { id: number; name: string; price: number }[] }>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'My bookings', href: index() },
            { title: 'Book a service', href: create() },
        ],
    },
});

const fieldClass =
    'w-full rounded-md border border-input bg-background px-3 py-2 text-sm';
</script>

<template>
    <Head title="Book a service" />

    <div class="max-w-xl p-4">
        <Heading title="Book a service" />

        <Form
            v-bind="store.form()"
            class="space-y-6"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="service_id">Service</Label>
                <select
                    id="service_id"
                    name="service_id"
                    :class="fieldClass"
                    required
                >
                    <option value="">Choose a service</option>
                    <option
                        v-for="service in services"
                        :key="service.id"
                        :value="service.id"
                    >
                        {{ service.name }} ({{ formatPrice(service.price) }})
                    </option>
                </select>
                <InputError :message="errors.service_id" />
            </div>

            <div class="grid gap-2">
                <Label for="scheduled_at">Date and time</Label>
                <Input
                    id="scheduled_at"
                    name="scheduled_at"
                    type="datetime-local"
                    required
                />
                <InputError :message="errors.scheduled_at" />
            </div>

            <div class="grid gap-2">
                <Label for="address">Address</Label>
                <Input
                    id="address"
                    name="address"
                    autocomplete="street-address"
                    required
                />
                <InputError :message="errors.address" />
            </div>

            <div class="grid gap-2">
                <Label for="notes">Notes (optional)</Label>
                <textarea
                    id="notes"
                    name="notes"
                    rows="3"
                    :class="fieldClass"
                />
                <InputError :message="errors.notes" />
            </div>

            <div class="grid gap-2">
                <Label for="payment_method">Payment method</Label>
                <select
                    id="payment_method"
                    name="payment_method"
                    :class="fieldClass"
                    required
                >
                    <option value="cash">Cash</option>
                    <option value="online">Online</option>
                </select>
                <InputError :message="errors.payment_method" />
            </div>

            <Button type="submit" :disabled="processing">Book service</Button>
        </Form>
    </div>
</template>
