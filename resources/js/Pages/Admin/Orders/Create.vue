<script setup>
import { computed } from "vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import { rupiah } from "@/format";

const props = defineProps({
    services: {
        type: Array,
        default: () => [],
    },
});

const form = useForm({
    nama_pelanggan: "",
    service_id: "",
    alamat_jemput: "",
    jadwal_jemput: "",
    no_whatsapp: "",
    metode_pengantaran: "antar",
    alamat_pengantaran: "",
});

const waktuMinimal = computed(() => {
    const waktu = new Date();
    waktu.setHours(waktu.getHours() + 1);

    const lokal = new Date(waktu.getTime() - waktu.getTimezoneOffset() * 60000);

    return lokal.toISOString().slice(0, 16);
});

const layananDipilih = computed(() =>
    props.services.find((service) => service.id == form.service_id),
);

function submit() {
    form.post("/admin/orders", {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Tambah Pesanan" />

    <AppLayout>
        <div class="mx-auto max-w-5xl space-y-6">
            <!-- HEADER -->
            <div
                class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center"
            >
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Tambah Pesanan
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Buat pesanan laundry untuk pelanggan.
                    </p>
                </div>

                <Link
                    href="/admin/orders"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-600 transition hover:bg-gray-100"
                >
                    Kembali
                </Link>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- 1. INFORMASI PELANGGAN -->
                <div
                    class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm"
                >
                    <div class="mb-5">
                        <h2 class="text-lg font-bold text-gray-800">
                            1. Informasi Pelanggan
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Masukkan identitas pelanggan yang memesan laundry.
                        </p>
                    </div>

                    <div>
                        <label
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Nama Pelanggan
                        </label>

                        <input
                            v-model="form.nama_pelanggan"
                            type="text"
                            maxlength="255"
                            placeholder="Ketik nama pelanggan"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                        />

                        <p
                            v-if="form.errors.nama_pelanggan"
                            class="mt-2 text-sm text-red-600"
                        >
                            {{ form.errors.nama_pelanggan }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Nama dapat diisi meskipun pelanggan belum memiliki
                            akun.
                        </p>
                    </div>
                </div>

                <!-- 2. PILIH LAYANAN -->
                <div
                    class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm"
                >
                    <div class="mb-5">
                        <h2 class="text-lg font-bold text-gray-800">
                            2. Pilih Layanan
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Pilih jenis layanan laundry yang diinginkan.
                        </p>
                    </div>

                    <div
                        v-if="services.length > 0"
                        class="grid gap-4 sm:grid-cols-2"
                    >
                        <label
                            v-for="service in services"
                            :key="service.id"
                            class="cursor-pointer rounded-xl border p-4 transition"
                            :class="
                                form.service_id == service.id
                                    ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-100'
                                    : 'border-gray-200 hover:border-blue-300'
                            "
                        >
                            <input
                                v-model="form.service_id"
                                type="radio"
                                :value="service.id"
                                class="sr-only"
                            />

                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-bold text-gray-800">
                                        {{ service.nama_layanan }}
                                    </h3>

                                    <p
                                        class="mt-2 text-sm font-semibold text-blue-600"
                                    >
                                        {{ rupiah(service.harga_per_kg) }}/kg
                                    </p>
                                </div>

                                <span
                                    v-if="form.service_id == service.id"
                                    class="rounded-full bg-blue-600 px-2 py-1 text-xs font-semibold text-white"
                                >
                                    Dipilih
                                </span>
                            </div>
                        </label>
                    </div>

                    <div
                        v-else
                        class="rounded-lg bg-yellow-50 p-4 text-sm text-yellow-700"
                    >
                        Belum ada layanan laundry yang aktif.
                    </div>

                    <p
                        v-if="form.errors.service_id"
                        class="mt-3 text-sm text-red-600"
                    >
                        {{ form.errors.service_id }}
                    </p>
                </div>

                <!-- 3. INFORMASI PENJEMPUTAN -->
                <div
                    class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm"
                >
                    <div class="mb-5">
                        <h2 class="text-lg font-bold text-gray-800">
                            3. Informasi Penjemputan
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Masukkan informasi pengambilan pakaian pelanggan.
                        </p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Nomor WhatsApp
                            </label>

                            <input
                                v-model="form.no_whatsapp"
                                type="text"
                                placeholder="Contoh: 081234567890"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                            />

                            <p
                                v-if="form.errors.no_whatsapp"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ form.errors.no_whatsapp }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Alamat Penjemputan
                            </label>

                            <textarea
                                v-model="form.alamat_jemput"
                                rows="3"
                                placeholder="Masukkan alamat penjemputan pakaian"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                            ></textarea>

                            <p
                                v-if="form.errors.alamat_jemput"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ form.errors.alamat_jemput }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Jadwal Penjemputan
                            </label>

                            <input
                                v-model="form.jadwal_jemput"
                                type="datetime-local"
                                :min="waktuMinimal"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                            />

                            <p
                                v-if="form.errors.jadwal_jemput"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ form.errors.jadwal_jemput }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 4. METODE PENGANTARAN -->
                <div
                    class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm"
                >
                    <div class="mb-5">
                        <h2 class="text-lg font-bold text-gray-800">
                            4. Metode Pengantaran
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Tentukan bagaimana pakaian akan diterima pelanggan.
                        </p>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <label
                            class="cursor-pointer rounded-xl border p-4 transition"
                            :class="
                                form.metode_pengantaran === 'antar'
                                    ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-100'
                                    : 'border-gray-200 hover:border-blue-300'
                            "
                        >
                            <input
                                v-model="form.metode_pengantaran"
                                type="radio"
                                value="antar"
                                class="sr-only"
                            />

                            <h3 class="font-bold text-gray-800">
                                Diantar ke Alamat
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                Pesanan diantarkan ke alamat pelanggan.
                            </p>
                        </label>

                        <label
                            class="cursor-pointer rounded-xl border p-4 transition"
                            :class="
                                form.metode_pengantaran === 'ambil_sendiri'
                                    ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-100'
                                    : 'border-gray-200 hover:border-blue-300'
                            "
                        >
                            <input
                                v-model="form.metode_pengantaran"
                                type="radio"
                                value="ambil_sendiri"
                                class="sr-only"
                            />

                            <h3 class="font-bold text-gray-800">
                                Ambil Sendiri
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                Pelanggan mengambil pakaian langsung di laundry.
                            </p>
                        </label>
                    </div>

                    <p
                        v-if="form.errors.metode_pengantaran"
                        class="mt-2 text-sm text-red-600"
                    >
                        {{ form.errors.metode_pengantaran }}
                    </p>

                    <div
                        v-if="form.metode_pengantaran === 'antar'"
                        class="mt-5"
                    >
                        <label
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Alamat Pengantaran
                        </label>

                        <textarea
                            v-model="form.alamat_pengantaran"
                            rows="3"
                            placeholder="Masukkan alamat pengantaran pakaian"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                        ></textarea>

                        <p
                            v-if="form.errors.alamat_pengantaran"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.alamat_pengantaran }}
                        </p>
                    </div>
                </div>

                <!-- RINGKASAN -->
                <div
                    v-if="layananDipilih"
                    class="rounded-xl border border-blue-200 bg-blue-50 p-5"
                >
                    <h3 class="font-bold text-gray-800">Ringkasan Pesanan</h3>

                    <div class="mt-3 space-y-2 text-sm">
                        <div class="flex justify-between gap-3">
                            <span class="text-gray-600">Pelanggan</span>
                            <span class="font-semibold text-gray-800">
                                {{ form.nama_pelanggan || "-" }}
                            </span>
                        </div>

                        <div class="flex justify-between gap-3">
                            <span class="text-gray-600">Layanan</span>
                            <span class="font-semibold text-gray-800">
                                {{ layananDipilih.nama_layanan }}
                            </span>
                        </div>

                        <div class="flex justify-between gap-3">
                            <span class="text-gray-600">Harga per kg</span>
                            <span class="font-semibold text-blue-700">
                                {{ rupiah(layananDipilih.harga_per_kg) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- TOMBOL -->
                <div
                    class="flex flex-col-reverse justify-end gap-3 sm:flex-row"
                >
                    <Link
                        href="/admin/orders"
                        class="rounded-lg border border-gray-300 px-6 py-3 text-center text-sm font-semibold text-gray-600 transition hover:bg-gray-100"
                    >
                        Batal
                    </Link>

                    <button
                        type="submit"
                        :disabled="form.processing || services.length === 0"
                        class="rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        {{
                            form.processing ? "Menyimpan..." : "Simpan Pesanan"
                        }}
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
