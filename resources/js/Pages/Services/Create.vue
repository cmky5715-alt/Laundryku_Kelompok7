<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import ServiceForm from "@/Components/ServiceForm.vue";
import { Head } from "@inertiajs/vue3";
</script>

<template>
    <Head title="Tambah Layanan" />

    <AppLayout title="Tambah Layanan">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Tambah Layanan Laundry
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Masukkan informasi layanan laundry yang akan ditawarkan.
            </p>
        </div>

        <ServiceForm />
    </AppLayout>
</template>
