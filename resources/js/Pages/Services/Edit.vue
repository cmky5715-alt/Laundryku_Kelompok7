<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import ServiceForm from "@/Components/ServiceForm.vue";
import { Head } from "@inertiajs/vue3";

defineProps({
    service: Object,
});
</script>

<template>
    <Head title="Edit Layanan" />

    <AppLayout title="Edit Layanan">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Edit Layanan Laundry
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi layanan yang dipilih.
            </p>
        </div>

        <ServiceForm :service="service" />
    </AppLayout>
</template>
