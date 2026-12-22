<script setup>
import { ref, watch, onBeforeUnmount } from "vue";
import { Head, Link, router } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import Pagination from "@/Components/Pagination.vue";
import { rupiah, tanggalWaktu } from "@/format";

const props = defineProps({
    orders: Object,
    filters: Object,
});

const q = ref(props.filters?.q ?? "");
let timer = null;

watch(q, (value) => {
    clearTimeout(timer);

    timer = setTimeout(() => {
        router.get(
            "/admin/orders",
            {
                q: value.trim() || undefined,
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    }, 400);
});

onBeforeUnmount(() => clearTimeout(timer));

function statusLabel(status) {
    const labels = {
        menunggu_penjemputan: "Menunggu Penjemputan",
        sedang_diproses: "Sedang Diproses",
        selesai: "Selesai",
        siap_diantar: "Siap Diantar",
        sudah_diantar: "Sudah Diantar",
        sudah_diambil: "Sudah Diambil",
    };

    return labels[status] ?? status;
}

function statusClass(status) {
    const classes = {
        menunggu_penjemputan: "bg-yellow-100 text-yellow-700",
        sedang_diproses: "bg-blue-100 text-blue-700",
        selesai: "bg-purple-100 text-purple-700",
        siap_diantar: "bg-indigo-100 text-indigo-700",
        sudah_diantar: "bg-green-100 text-green-700",
        sudah_diambil: "bg-green-100 text-green-700",
    };

    return classes[status] ?? "bg-gray-100 text-gray-600";
}

// Mengambil nama pelanggan dari pesanan atau akun pelanggan.
function namaPelanggan(order) {
    return order.nama_pelanggan || order.user?.name || "-";
}
</script>

<template>
    <Head title="Kelola Pesanan" />

    <AppLayout title="Kelola Pesanan">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Kelola Pesanan Laundry
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Pantau pesanan pelanggan dan perbarui proses laundry.
            </p>
        </div>

        <div class="laundry-card mb-4">
            <label for="search" class="laundry-label"> Cari Pesanan </label>

            <input
                id="search"
                v-model="q"
                type="search"
                class="laundry-input md:max-w-md"
                placeholder="Cari kode pesanan, nama, atau WhatsApp..."
            />
        </div>

        <div class="laundry-card overflow-x-auto p-0">
            <table class="laundry-table min-w-full">
                <thead>
                    <tr>
                        <th class="px-5 py-4 text-left">Kode</th>
                        <th class="px-5 py-4 text-left">Pelanggan</th>
                        <th class="px-5 py-4 text-left">Layanan</th>
                        <th class="px-5 py-4 text-left">Jadwal Jemput</th>
                        <th class="px-5 py-4 text-left">Berat</th>
                        <th class="px-5 py-4 text-left">Total</th>
                        <th class="px-5 py-4 text-left">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <tr v-for="order in orders.data" :key="order.id">
                        <td class="px-5 py-4 font-semibold text-gray-800">
                            {{ order.kode_pesanan }}
                        </td>

                        <td class="px-5 py-4">
                            <span class="font-medium text-gray-800">
                                {{ namaPelanggan(order) }}
                            </span>
                        </td>

                        <td class="px-5 py-4">
                            {{ order.service?.nama_layanan ?? "-" }}
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap">
                            {{ tanggalWaktu(order.jadwal_jemput) }}
                        </td>

                        <td class="px-5 py-4">
                            {{ order.berat_kg ? `${order.berat_kg} kg` : "-" }}
                        </td>

                        <td class="px-5 py-4 font-semibold text-blue-600">
                            {{
                                order.total_harga
                                    ? rupiah(order.total_harga)
                                    : "-"
                            }}
                        </td>

                        <td class="px-5 py-4">
                            <span
                                class="rounded-full px-3 py-1 text-xs font-semibold"
                                :class="statusClass(order.status)"
                            >
                                {{ statusLabel(order.status) }}
                            </span>
                        </td>

                        <td class="px-5 py-4 text-center">
                            <Link
                                :href="`/admin/orders/${order.id}`"
                                class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-600 hover:bg-blue-100"
                            >
                                Kelola
                            </Link>
                        </td>
                    </tr>

                    <tr v-if="!orders.data.length">
                        <td
                            colspan="8"
                            class="px-5 py-10 text-center text-gray-400"
                        >
                            Belum ada pesanan yang ditemukan.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :links="orders.links" />
    </AppLayout>
</template>
