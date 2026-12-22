<script setup>
import { computed, ref, watch, onBeforeUnmount } from "vue";
import { Head, Link, router } from "@inertiajs/vue3";
import axios from "axios";

import AppLayout from "@/Layouts/AppLayout.vue";
import Pagination from "@/Components/Pagination.vue";
import { rupiah } from "@/format";

const props = defineProps({
    services: Object,
    statistik: Object,
});

const q = ref("");
const hasil = ref(null);
const memuat = ref(false);

let timer = null;
let controller = null;

watch(q, (nilai) => {
    clearTimeout(timer);

    if (controller) {
        controller.abort();
    }

    if (!nilai.trim()) {
        hasil.value = null;
        memuat.value = false;
        return;
    }

    memuat.value = true;

    timer = setTimeout(async () => {
        controller = new AbortController();

        try {
            const { data } = await axios.get("/services/search", {
                params: {
                    q: nilai,
                },
                signal: controller.signal,
            });

            hasil.value = data;
            memuat.value = false;
        } catch (error) {
            if (!axios.isCancel(error)) {
                memuat.value = false;
            }
        }
    }, 400);
});

onBeforeUnmount(() => {
    clearTimeout(timer);

    if (controller) {
        controller.abort();
    }
});

const daftar = computed(() => {
    return hasil.value ?? props.services.data;
});

function nomorBaris(index) {
    if (hasil.value !== null) {
        return index + 1;
    }

    return (props.services.from ?? 1) + index;
}

function hapus(service) {
    const yakin = confirm(
        `Apakah Anda yakin ingin menghapus layanan ${service.nama_layanan}?`,
    );

    if (yakin) {
        router.delete(`/services/${service.id}`, {
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <Head title="Data Layanan" />

    <AppLayout title="Data Layanan">
        <!-- Judul halaman -->
        <div
            class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
        >
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Data Layanan Laundry
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Kelola jenis layanan dan harga laundry per kilogram.
                </p>
            </div>

            <Link href="/services/create" class="laundry-btn text-center">
                + Tambah Layanan
            </Link>
        </div>

        <!-- Ringkasan -->
        <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="laundry-card">
                <p class="text-sm text-gray-500">Total Layanan</p>
                <p class="mt-2 text-2xl font-bold text-gray-800">
                    {{ services.total }}
                </p>
            </div>

            <div class="laundry-card">
                <p class="text-sm text-gray-500">Layanan Aktif</p>
                <p class="mt-2 text-2xl font-bold text-green-600">
                    {{ services.data.filter((item) => item.is_active).length }}
                </p>
            </div>

            <div class="laundry-card">
                <p class="text-sm text-gray-500">Layanan Tidak Aktif</p>
                <p class="mt-2 text-2xl font-bold text-gray-500">
                    {{ services.data.filter((item) => !item.is_active).length }}
                </p>
            </div>
        </div>

        <!-- Pencarian -->
        <div class="laundry-card mb-4">
            <div
                class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between"
            >
                <div class="w-full md:max-w-md">
                    <label for="search" class="laundry-label">
                        Cari Layanan
                    </label>

                    <input
                        id="search"
                        v-model="q"
                        type="search"
                        class="laundry-input"
                        placeholder="Cari nama atau deskripsi layanan..."
                    />
                </div>

                <div class="text-sm text-gray-500">
                    <span v-if="memuat">Sedang mencari...</span>

                    <span v-else-if="hasil !== null">
                        Ditemukan {{ hasil.length }} layanan (maksimal 20).
                    </span>

                    <span v-else>
                        Menampilkan {{ services.data.length }} data pada halaman
                        ini.
                    </span>
                </div>
            </div>
        </div>

        <!-- Tabel layanan -->
        <div class="laundry-card overflow-x-auto p-0">
            <table class="laundry-table min-w-full">
                <thead>
                    <tr>
                        <th class="px-5 py-4 text-left">No</th>
                        <th class="px-5 py-4 text-left">Nama Layanan</th>
                        <th class="px-5 py-4 text-left">Harga / Kg</th>
                        <th class="px-5 py-4 text-left">Deskripsi</th>
                        <th class="px-5 py-4 text-left">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <tr v-for="(service, index) in daftar" :key="service.id">
                        <td class="px-5 py-4">
                            {{ nomorBaris(index) }}
                        </td>

                        <td class="px-5 py-4 font-semibold text-gray-800">
                            {{ service.nama_layanan }}
                        </td>

                        <td class="px-5 py-4 font-medium text-blue-600">
                            {{ rupiah(service.harga_per_kg) }}
                        </td>

                        <td class="px-5 py-4 text-gray-600">
                            {{ service.deskripsi || "-" }}
                        </td>

                        <td class="px-5 py-4">
                            <span
                                class="rounded-full px-3 py-1 text-xs font-semibold"
                                :class="
                                    service.is_active
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-gray-100 text-gray-600'
                                "
                            >
                                {{
                                    service.is_active ? "Aktif" : "Tidak Aktif"
                                }}
                            </span>
                        </td>

                        <td class="px-5 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <Link
                                    :href="`/services/${service.id}/edit`"
                                    class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-600 hover:bg-blue-100"
                                >
                                    Edit
                                </Link>

                                <button
                                    type="button"
                                    @click="hapus(service)"
                                    class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-100"
                                >
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr v-if="!daftar.length">
                        <td
                            colspan="6"
                            class="px-5 py-10 text-center text-gray-400"
                        >
                            Tidak ada data layanan yang ditemukan.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Paginasi hanya tampil saat tidak melakukan pencarian -->
        <Pagination v-if="hasil === null" :links="services.links" />
    </AppLayout>
</template>
