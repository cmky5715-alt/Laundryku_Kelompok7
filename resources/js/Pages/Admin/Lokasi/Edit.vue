<script setup>
import { Head, useForm } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import LokasiPicker from "@/Components/LokasiPicker.vue";

const props = defineProps({
    lokasi: { type: Object, default: null },
    mapsKey: String,
});

const form = useForm({
    alamat: props.lokasi?.alamat ?? "",
    latitude: props.lokasi?.latitude ?? null,
    longitude: props.lokasi?.longitude ?? null,
});
</script>

<template>
    <Head title="Lokasi Usaha" />

    <AppLayout title="Lokasi Usaha">
        <div class="laundry-card max-w-3xl space-y-4">
            <p class="text-sm text-gray-500">
                Titik ini menjadi patokan jarak penjemputan dan pengantaran. Perubahan tidak mengubah ongkir pesanan lama.
            </p>

            <LokasiPicker
                v-model:alamat="form.alamat"
                v-model:lat="form.latitude"
                v-model:lng="form.longitude"
                :maps-key="mapsKey"
                huruf="L"
                warna="#0f172a"
                label="Alamat usaha"
            />

            <p v-for="(pesan, kunci) in form.errors" :key="kunci" class="text-sm text-red-600">{{ pesan }}</p>

            <button
                type="button"
                class="laundry-btn disabled:opacity-50"
                :disabled="form.processing"
                @click="form.put('/admin/lokasi', { preserveScroll: true })"
            >
                Simpan lokasi
            </button>
        </div>
    </AppLayout>
</template>
