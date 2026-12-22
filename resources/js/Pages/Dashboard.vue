<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import BarChart from "@/Components/BarChart.vue";
import { rupiah, tanggalWaktu } from "@/format";
import { Link } from "@inertiajs/vue3";

defineProps({
    role: String,
    statistik: Object,
    grafik: {
        type: Object,
        default: () => ({
            labels: [],
            values: [],
        }),
    },
    pesananTerbaru: {
        type: Array,
        default: () => [],
    },
});

const statusClass = (status) => {
    const classes = {
        menunggu_penjemputan: "bg-yellow-50 text-yellow-700",
        sedang_diproses: "bg-blue-50 text-blue-700",
        selesai: "bg-green-50 text-green-700",
        siap_diantar: "bg-purple-50 text-purple-700",
        sudah_diantar: "bg-emerald-50 text-emerald-700",
        sudah_diambil: "bg-emerald-50 text-emerald-700",
    };

    return classes[status] ?? "bg-slate-100 text-slate-600";
};
</script>

<template>
    <AppLayout title="Dashboard">
        <!-- =================================
             DASHBOARD ADMIN
        ================================== -->
        <template v-if="role === 'admin'">
            <!-- HEADER DASHBOARD ADMIN -->
            <div
                class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
            >
                <div>
                    <h2 class="text-xl font-bold text-slate-800">
                        Ringkasan Laundry
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Pantau aktivitas pemesanan laundry secara keseluruhan.
                    </p>
                </div>

                <!-- TOMBOL AKSI ADMIN -->
                <div class="flex flex-wrap gap-2">
                    <Link
                        href="/admin/orders"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                    >
                        Kelola Pesanan
                    </Link>

                    <Link
                        href="/admin/orders/create"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700"
                    >
                        <span class="text-lg leading-none">+</span>
                        Tambah Pesanan
                    </Link>
                </div>
            </div>

            <!-- KARTU STATISTIK -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="laundry-card">
                    <p class="text-sm text-slate-500">Total Pesanan</p>

                    <h3 class="mt-3 text-3xl font-bold text-slate-800">
                        {{ statistik.total_pesanan }}
                    </h3>

                    <p class="mt-2 text-xs text-slate-400">
                        Seluruh pesanan masuk
                    </p>
                </div>

                <div class="laundry-card">
                    <p class="text-sm text-slate-500">Menunggu Penjemputan</p>

                    <h3 class="mt-3 text-3xl font-bold text-yellow-600">
                        {{ statistik.menunggu_penjemputan }}
                    </h3>

                    <p class="mt-2 text-xs text-slate-400">
                        Pesanan menunggu diambil
                    </p>
                </div>

                <div class="laundry-card">
                    <p class="text-sm text-slate-500">Sedang Diproses</p>

                    <h3 class="mt-3 text-3xl font-bold text-blue-600">
                        {{ statistik.sedang_diproses }}
                    </h3>

                    <p class="mt-2 text-xs text-slate-400">
                        Pakaian sedang dikerjakan
                    </p>
                </div>

                <div class="laundry-card">
                    <p class="text-sm text-slate-500">Pesanan Selesai</p>

                    <h3 class="mt-3 text-3xl font-bold text-green-600">
                        {{ statistik.pesanan_selesai }}
                    </h3>

                    <p class="mt-2 text-xs text-slate-400">
                        Proses laundry telah selesai
                    </p>
                </div>
            </div>

            <!-- GRAFIK DAN TOTAL LAYANAN -->
            <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-3">
                <!-- GRAFIK PESANAN -->
                <div class="laundry-card xl:col-span-2">
                    <div class="mb-5">
                        <h3 class="font-bold text-slate-800">
                            Statistik Pesanan
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Jumlah pesanan enam bulan terakhir.
                        </p>
                    </div>

                    <BarChart
                        :labels="grafik.labels"
                        :values="grafik.values"
                        title="Jumlah Pesanan"
                    />
                </div>

                <!-- TOTAL LAYANAN -->
                <div class="laundry-card">
                    <p class="text-sm text-slate-500">Total Layanan</p>

                    <h3 class="mt-4 text-4xl font-bold text-blue-600">
                        {{ statistik.total_layanan }}
                    </h3>

                    <p class="mt-2 text-sm text-slate-500">
                        Jenis layanan laundry yang tersedia dalam sistem.
                    </p>

                    <Link
                        href="/services"
                        class="mt-6 inline-flex rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700"
                    >
                        Kelola Layanan
                    </Link>
                </div>
            </div>

            <!-- PESANAN TERBARU ADMIN -->
            <div class="laundry-card mt-6">
                <div
                    class="mb-5 flex flex-wrap items-center justify-between gap-3"
                >
                    <div>
                        <h3 class="font-bold text-slate-800">
                            Pesanan Terbaru
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Daftar pesanan yang baru masuk.
                        </p>
                    </div>

                    <Link
                        href="/admin/orders"
                        class="text-sm font-semibold text-blue-600 hover:text-blue-700"
                    >
                        Lihat Semua
                    </Link>
                </div>

                <div class="overflow-x-auto">
                    <table class="laundry-table">
                        <thead>
                            <tr>
                                <th>Kode Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr v-for="order in pesananTerbaru" :key="order.id">
                                <td class="font-semibold text-slate-800">
                                    {{ order.kode_pesanan }}
                                </td>

                                <td>
                                    {{ order.user?.name ?? "-" }}
                                </td>

                                <td>
                                    {{ order.service?.nama_layanan ?? "-" }}
                                </td>

                                <td>
                                    {{ tanggalWaktu(order.created_at) }}
                                </td>

                                <td>
                                    <span
                                        class="inline-block rounded-full px-3 py-1 text-xs font-semibold"
                                        :class="statusClass(order.status)"
                                    >
                                        {{ order.status_label }}
                                    </span>
                                </td>
                            </tr>

                            <tr v-if="pesananTerbaru.length === 0">
                                <td
                                    colspan="5"
                                    class="py-8 text-center text-slate-400"
                                >
                                    Belum ada pesanan.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        <!-- =================================
             DASHBOARD CUSTOMER
        ================================== -->
        <template v-else>
            <!-- HEADER CUSTOMER -->
            <div class="mb-6">
                <h2 class="text-xl font-bold text-slate-800">
                    Dashboard Pelanggan
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Pantau pesanan dan layanan laundry Anda.
                </p>
            </div>

            <!-- STATISTIK CUSTOMER -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="laundry-card">
                    <p class="text-sm text-slate-500">Total Pesanan</p>

                    <h3 class="mt-3 text-3xl font-bold text-slate-800">
                        {{ statistik.total_pesanan }}
                    </h3>
                </div>

                <div class="laundry-card">
                    <p class="text-sm text-slate-500">Pesanan Berjalan</p>

                    <h3 class="mt-3 text-3xl font-bold text-blue-600">
                        {{ statistik.pesanan_aktif }}
                    </h3>
                </div>

                <div class="laundry-card">
                    <p class="text-sm text-slate-500">Sudah Diantar</p>

                    <h3 class="mt-3 text-3xl font-bold text-green-600">
                        {{ statistik.pesanan_selesai }}
                    </h3>
                </div>
            </div>

            <!-- AJAKAN BUAT PESANAN -->
            <div class="mt-6 rounded-2xl bg-blue-600 p-6 text-white md:p-8">
                <h3 class="text-xl font-bold">Butuh layanan laundry?</h3>

                <p class="mt-2 max-w-xl text-sm leading-6 text-blue-100">
                    Pilih layanan laundry yang Anda butuhkan. Kami akan
                    menjemput pakaian sesuai jadwal yang Anda tentukan.
                </p>

                <Link
                    href="/pesanan/buat"
                    class="mt-5 inline-flex rounded-lg bg-white px-5 py-3 text-sm font-bold text-blue-700 transition hover:bg-blue-50"
                >
                    + Buat Pesanan
                </Link>
            </div>

            <!-- RIWAYAT PESANAN CUSTOMER -->
            <div class="laundry-card mt-6">
                <div
                    class="mb-5 flex flex-wrap items-center justify-between gap-3"
                >
                    <div>
                        <h3 class="font-bold text-slate-800">
                            Pesanan Terbaru Saya
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Pantau perkembangan pesanan laundry Anda.
                        </p>
                    </div>

                    <Link
                        href="/pesanan"
                        class="text-sm font-semibold text-blue-600 hover:text-blue-700"
                    >
                        Lihat Riwayat
                    </Link>
                </div>

                <div class="overflow-x-auto">
                    <table class="laundry-table">
                        <thead>
                            <tr>
                                <th>Kode Pesanan</th>
                                <th>Layanan</th>
                                <th>Tanggal</th>
                                <th>Berat</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr v-for="order in pesananTerbaru" :key="order.id">
                                <td class="font-semibold text-slate-800">
                                    {{ order.kode_pesanan }}
                                </td>

                                <td>
                                    {{ order.service?.nama_layanan ?? "-" }}
                                </td>

                                <td>
                                    {{ tanggalWaktu(order.created_at) }}
                                </td>

                                <td>
                                    {{
                                        order.berat_kg
                                            ? order.berat_kg + " kg"
                                            : "Belum ditimbang"
                                    }}
                                </td>

                                <td>
                                    <span
                                        class="inline-block rounded-full px-3 py-1 text-xs font-semibold"
                                        :class="statusClass(order.status)"
                                    >
                                        {{ order.status_label }}
                                    </span>
                                </td>
                            </tr>

                            <tr v-if="pesananTerbaru.length === 0">
                                <td
                                    colspan="5"
                                    class="py-8 text-center text-slate-400"
                                >
                                    Anda belum memiliki pesanan.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>
    </AppLayout>
</template>
