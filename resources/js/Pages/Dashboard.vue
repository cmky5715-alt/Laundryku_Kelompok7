<script setup>
import { computed, ref } from "vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import BarChart from "@/Components/BarChart.vue";
import { rupiah, tanggalWaktu } from "@/format";
import { Link, router, usePage } from "@inertiajs/vue3";

const props = defineProps({
    role: String,
    namaPelanggan: {
        type: String,
        default: "Pelanggan",
    },
    statistik: {
        type: Object,
        default: () => ({}),
    },
    grafik: {
        type: Object,
        default: () => ({
            labels: [],
            values: [],
        }),
    },
    periode: {
        type: String,
        default: "bulanan",
    },
    pesananTerbaru: {
        type: Array,
        default: () => [],
    },
    pesananAktif: {
        type: Object,
        default: null,
    },
    layanan: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();

const sedangMengirimLaporan = ref(false);

const flashSuccess = computed(() => page.props.flash?.success ?? "");
const flashError = computed(() => page.props.flash?.error ?? "");

const tanggalHariIni = computed(() => {
    return new Date().toLocaleDateString("id-ID", {
        weekday: "long",
        day: "numeric",
        month: "long",
        year: "numeric",
    });
});

const inisialNama = computed(() => {
    return props.namaPelanggan
        .split(" ")
        .filter(Boolean)
        .slice(0, 2)
        .map((kata) => kata[0])
        .join("")
        .toUpperCase();
});

// =====================================
// KIRIM LAPORAN WHATSAPP
// =====================================

const kirimLaporanWhatsApp = () => {
    if (sedangMengirimLaporan.value) {
        return;
    }

    sedangMengirimLaporan.value = true;

    router.post(
        "/admin/laporan/kirim-whatsapp",
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                sedangMengirimLaporan.value = false;
            },
        },
    );
};

const statusClass = (status) => {
    const classes = {
        menunggu_penjemputan: "bg-amber-50 text-amber-700",
        sedang_diproses: "bg-blue-50 text-blue-700",
        selesai: "bg-green-50 text-green-700",
        siap_diantar: "bg-violet-50 text-violet-700",
        sudah_diantar: "bg-emerald-50 text-emerald-700",
        sudah_diambil: "bg-emerald-50 text-emerald-700",
    };

    return classes[status] ?? "bg-slate-100 text-slate-600";
};

const statusNama = (status) => {
    const labels = {
        menunggu_penjemputan: "Menunggu Penjemputan",
        sedang_diproses: "Sedang Diproses",
        selesai: "Selesai",
        siap_diantar: "Siap Diantar",
        sudah_diantar: "Sudah Diantar",
        sudah_diambil: "Sudah Diambil",
    };

    return labels[status] ?? status ?? "-";
};

const ubahPeriode = (event) => {
    router.get(
        "/dashboard",
        { periode: event.target.value },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        },
    );
};
</script>

<template>
    <AppLayout title="Dasbor">
        <div class="space-y-4">
            <!-- =====================================================
                 DASBOR ADMIN
            ====================================================== -->
            <template v-if="role === 'admin'">
                <!-- HEADER -->
                <div
                    class="flex flex-col justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm sm:flex-row sm:items-center"
                >
                    <div>
                        <p
                            class="text-[11px] font-bold tracking-wide text-blue-600"
                        >
                            HALO, ADMIN!
                        </p>

                        <h1 class="mt-0.5 text-xl font-bold text-[#172554]">
                            Dasbor
                        </h1>

                        <p class="mt-1 text-xs text-slate-500">
                            Ringkasan aktivitas usaha laundry Anda.
                        </p>

                        <p class="mt-1.5 text-[11px] text-slate-400">
                            {{ tanggalHariIni }}
                        </p>
                    </div>

                    <div
                        class="flex flex-wrap items-center justify-between gap-3 sm:justify-end"
                    >
                        <button
                            type="button"
                            @click="kirimLaporanWhatsApp"
                            :disabled="sedangMengirimLaporan"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            <svg
                                v-if="!sedangMengirimLaporan"
                                class="h-4 w-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M21 11.5a8.4 8.4 0 01-12.5 7.3L3 20l1.2-5.2A8.4 8.4 0 1121 11.5z"
                                />
                            </svg>

                            <svg
                                v-else
                                class="h-4 w-4 animate-spin"
                                fill="none"
                                viewBox="0 0 24 24"
                            >
                                <circle
                                    class="opacity-25"
                                    cx="12"
                                    cy="12"
                                    r="10"
                                    stroke="currentColor"
                                    stroke-width="4"
                                />
                                <path
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
                                />
                            </svg>

                            {{
                                sedangMengirimLaporan
                                    ? "Mengirim..."
                                    : "Kirim Laporan WhatsApp"
                            }}
                        </button>

                        <div class="flex items-center gap-2">
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700"
                            >
                                A
                            </div>

                            <div class="hidden sm:block">
                                <p class="text-xs font-bold text-slate-800">
                                    Administrator
                                </p>
                                <p class="text-[11px] text-slate-500">
                                    Pengelola Laundry
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- NOTIFIKASI LAPORAN -->
                <div
                    v-if="flashSuccess"
                    class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-700"
                >
                    {{ flashSuccess }}
                </div>

                <div
                    v-if="flashError"
                    class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700"
                >
                    {{ flashError }}
                </div>

                <!-- KONTEN DUA KOLOM -->
                <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-12">
                    <!-- KOLOM KIRI -->
                    <div class="space-y-4 xl:col-span-7">
                        <!-- STATISTIK -->
                        <section>
                            <div class="mb-2">
                                <h2 class="text-sm font-bold text-[#172554]">
                                    Ringkasan Usaha
                                </h2>
                                <p class="text-xs text-slate-500">
                                    Informasi umum aktivitas laundry.
                                </p>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <!-- Total Pesanan -->
                                <div
                                    class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm"
                                >
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <div>
                                            <p class="text-xs text-slate-500">
                                                Total Pesanan
                                            </p>
                                            <h3
                                                class="mt-1 text-2xl font-bold text-[#172554]"
                                            >
                                                {{
                                                    statistik.total_pesanan ?? 0
                                                }}
                                            </h3>
                                        </div>

                                        <div
                                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600"
                                        >
                                            <svg
                                                class="h-5 w-5"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.8"
                                                    d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"
                                                />
                                            </svg>
                                        </div>
                                    </div>
                                    <p class="mt-2 text-[10px] text-slate-400">
                                        Seluruh pesanan tercatat
                                    </p>
                                </div>

                                <!-- Sedang Diproses -->
                                <div
                                    class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm"
                                >
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <div>
                                            <p class="text-xs text-slate-500">
                                                Sedang Diproses
                                            </p>
                                            <h3
                                                class="mt-1 text-2xl font-bold text-blue-600"
                                            >
                                                {{
                                                    statistik.sedang_diproses ??
                                                    0
                                                }}
                                            </h3>
                                        </div>
                                        <div
                                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600"
                                        >
                                            <svg
                                                class="h-5 w-5"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.8"
                                                    d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"
                                                />
                                            </svg>
                                        </div>
                                    </div>
                                    <p class="mt-2 text-[10px] text-slate-400">
                                        Pesanan sedang dikerjakan
                                    </p>
                                </div>

                                <!-- Pesanan Selesai -->
                                <div
                                    class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm"
                                >
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <div>
                                            <p class="text-xs text-slate-500">
                                                Pesanan Selesai
                                            </p>
                                            <h3
                                                class="mt-1 text-2xl font-bold text-emerald-600"
                                            >
                                                {{
                                                    statistik.pesanan_selesai ??
                                                    0
                                                }}
                                            </h3>
                                        </div>
                                        <div
                                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600"
                                        >
                                            <svg
                                                class="h-5 w-5"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M5 13l4 4L19 7"
                                                />
                                            </svg>
                                        </div>
                                    </div>
                                    <p class="mt-2 text-[10px] text-slate-400">
                                        Pesanan telah diselesaikan
                                    </p>
                                </div>

                                <!-- Pendapatan -->
                                <div
                                    class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm"
                                >
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <div class="min-w-0">
                                            <p class="text-xs text-slate-500">
                                                Total Pendapatan
                                            </p>
                                            <h3
                                                class="mt-1 break-words text-lg font-bold text-[#172554]"
                                            >
                                                {{
                                                    rupiah(
                                                        statistik.total_pendapatan ??
                                                            0,
                                                    )
                                                }}
                                            </h3>
                                        </div>
                                        <div
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600"
                                        >
                                            <svg
                                                class="h-5 w-5"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.8"
                                                    d="M12 8c-2.2 0-4 1.1-4 2.5S9.8 13 12 13s4 1.1 4 2.5S14.2 18 12 18m0-10V6m0 12v-2m9-4a9 9 0 11-18 0 9 9 0 0118 0z"
                                                />
                                            </svg>
                                        </div>
                                    </div>
                                    <p class="mt-2 text-[10px] text-slate-400">
                                        Dari pesanan yang diserahkan
                                    </p>
                                </div>
                            </div>
                        </section>

                        <!-- PESANAN TERBARU -->
                        <section
                            class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"
                        >
                            <div
                                class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-4 py-3"
                            >
                                <div>
                                    <h2
                                        class="text-sm font-bold text-[#172554]"
                                    >
                                        Pesanan Terbaru
                                    </h2>
                                    <p class="text-xs text-slate-500">
                                        Daftar pesanan yang baru masuk.
                                    </p>
                                </div>
                                <Link
                                    href="/admin/orders"
                                    class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-600 hover:bg-blue-100"
                                >
                                    Lihat Semua
                                </Link>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="laundry-table w-full text-xs">
                                    <thead>
                                        <tr>
                                            <th>Kode Pesanan</th>
                                            <th>Pelanggan</th>
                                            <th>Total Harga</th>
                                            <th>Status</th>
                                            <th>Detail</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="order in pesananTerbaru"
                                            :key="order.id"
                                        >
                                            <td
                                                class="whitespace-nowrap font-semibold text-[#172554]"
                                            >
                                                {{ order.kode_pesanan }}
                                            </td>
                                            <td>
                                                {{
                                                    order.nama_pelanggan ||
                                                    order.user?.name ||
                                                    "-"
                                                }}
                                            </td>
                                            <td
                                                class="whitespace-nowrap font-semibold text-slate-700"
                                            >
                                                {{
                                                    rupiah(
                                                        order.total_harga ?? 0,
                                                    )
                                                }}
                                            </td>
                                            <td>
                                                <span
                                                    class="inline-block whitespace-nowrap rounded-full px-2 py-1 text-[10px] font-semibold"
                                                    :class="
                                                        statusClass(
                                                            order.status,
                                                        )
                                                    "
                                                >
                                                    {{
                                                        statusNama(order.status)
                                                    }}
                                                </span>
                                            </td>
                                            <td>
                                                <Link
                                                    :href="`/admin/orders/${order.id}`"
                                                    class="inline-flex rounded-md bg-blue-50 px-2 py-1.5 text-[10px] font-semibold text-blue-600 hover:bg-blue-100"
                                                >
                                                    Detail
                                                </Link>
                                            </td>
                                        </tr>
                                        <tr v-if="pesananTerbaru.length === 0">
                                            <td
                                                colspan="5"
                                                class="py-8 text-center text-xs text-slate-400"
                                            >
                                                Belum ada pesanan.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="space-y-4 xl:col-span-5">
                        <!-- GRAFIK PENDAPATAN -->
                        <section
                            class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"
                        >
                            <div
                                class="mb-2 flex items-center justify-between gap-2"
                            >
                                <div>
                                    <h2
                                        class="text-sm font-bold text-[#172554]"
                                    >
                                        Grafik Pendapatan
                                    </h2>
                                    <p class="text-xs text-slate-500">
                                        Pendapatan berdasarkan periode.
                                    </p>
                                </div>
                                <select
                                    id="periode-pendapatan"
                                    :value="periode"
                                    @change="ubahPeriode"
                                    class="rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs font-medium text-slate-700 outline-none focus:border-blue-500"
                                >
                                    <option value="mingguan">Mingguan</option>
                                    <option value="bulanan">Bulanan</option>
                                    <option value="tahunan">Tahunan</option>
                                </select>
                            </div>

                            <div
                                v-if="
                                    grafik.values?.some(
                                        (nilai) => Number(nilai) > 0,
                                    )
                                "
                                class="mx-auto max-w-sm"
                            >
                                <BarChart
                                    :labels="grafik.labels"
                                    :values="grafik.values"
                                    title="Pendapatan Laundry"
                                />
                            </div>
                            <div
                                v-else
                                class="rounded-lg bg-slate-50 p-8 text-center"
                            >
                                <p class="text-xs font-semibold text-slate-600">
                                    Belum Ada Data Pendapatan
                                </p>
                                <p class="mt-1 text-[11px] text-slate-400">
                                    Data akan muncul setelah terdapat transaksi.
                                </p>
                            </div>
                        </section>

                        <!-- STATUS PESANAN -->
                        <section
                            class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"
                        >
                            <div class="mb-3">
                                <h2 class="text-sm font-bold text-[#172554]">
                                    Status Pesanan
                                </h2>
                                <p class="text-xs text-slate-500">
                                    Jumlah berdasarkan tahapan pengerjaan.
                                </p>
                            </div>

                            <div
                                class="grid grid-cols-2 gap-2 sm:grid-cols-3 xl:grid-cols-2"
                            >
                                <div
                                    class="rounded-lg border border-amber-100 bg-amber-50 p-2.5"
                                >
                                    <p class="text-lg font-bold text-amber-600">
                                        {{
                                            statistik.menunggu_penjemputan ?? 0
                                        }}
                                    </p>
                                    <p
                                        class="text-[10px] font-semibold text-amber-700"
                                    >
                                        Menunggu Penjemputan
                                    </p>
                                </div>
                                <div
                                    class="rounded-lg border border-blue-100 bg-blue-50 p-2.5"
                                >
                                    <p class="text-lg font-bold text-blue-600">
                                        {{ statistik.sedang_diproses ?? 0 }}
                                    </p>
                                    <p
                                        class="text-[10px] font-semibold text-blue-700"
                                    >
                                        Sedang Diproses
                                    </p>
                                </div>
                                <div
                                    class="rounded-lg border border-green-100 bg-green-50 p-2.5"
                                >
                                    <p class="text-lg font-bold text-green-600">
                                        {{ statistik.pesanan_selesai ?? 0 }}
                                    </p>
                                    <p
                                        class="text-[10px] font-semibold text-green-700"
                                    >
                                        Selesai
                                    </p>
                                </div>
                                <div
                                    class="rounded-lg border border-violet-100 bg-violet-50 p-2.5"
                                >
                                    <p
                                        class="text-lg font-bold text-violet-600"
                                    >
                                        {{ statistik.siap_diantar ?? 0 }}
                                    </p>
                                    <p
                                        class="text-[10px] font-semibold text-violet-700"
                                    >
                                        Siap Diantar
                                    </p>
                                </div>
                                <div
                                    class="rounded-lg border border-emerald-100 bg-emerald-50 p-2.5"
                                >
                                    <p
                                        class="text-lg font-bold text-emerald-600"
                                    >
                                        {{ statistik.sudah_diantar ?? 0 }}
                                    </p>
                                    <p
                                        class="text-[10px] font-semibold text-emerald-700"
                                    >
                                        Sudah Diantar
                                    </p>
                                </div>
                                <div
                                    class="rounded-lg border border-slate-200 bg-slate-50 p-2.5"
                                >
                                    <p class="text-lg font-bold text-slate-600">
                                        {{ statistik.sudah_diambil ?? 0 }}
                                    </p>
                                    <p
                                        class="text-[10px] font-semibold text-slate-600"
                                    >
                                        Sudah Diambil
                                    </p>
                                </div>
                            </div>
                        </section>

                        <!-- AKSES CEPAT -->
                        <section
                            class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"
                        >
                            <div class="mb-3">
                                <h2 class="text-sm font-bold text-[#172554]">
                                    Akses Cepat
                                </h2>
                                <p class="text-xs text-slate-500">
                                    Pintasan pengelolaan laundry.
                                </p>
                            </div>

                            <div class="space-y-2">
                                <Link
                                    href="/admin/orders/create"
                                    class="flex items-center gap-3 rounded-lg bg-blue-600 p-2.5 text-white transition hover:bg-blue-700"
                                >
                                    <span
                                        class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/15 text-xl"
                                        >+</span
                                    >
                                    <span>
                                        <span class="block text-xs font-bold"
                                            >Tambah Pesanan</span
                                        >
                                        <span
                                            class="block text-[10px] text-blue-100"
                                            >Buat pesanan pelanggan</span
                                        >
                                    </span>
                                </Link>

                                <Link
                                    href="/services"
                                    class="flex items-center gap-3 rounded-lg border border-slate-200 p-2.5 transition hover:border-blue-300 hover:bg-blue-50"
                                >
                                    <span
                                        class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-lg text-blue-600"
                                        >+</span
                                    >
                                    <span>
                                        <span
                                            class="block text-xs font-bold text-slate-800"
                                            >Kelola Layanan</span
                                        >
                                        <span
                                            class="block text-[10px] text-slate-500"
                                            >Atur layanan laundry</span
                                        >
                                    </span>
                                </Link>

                                <Link
                                    href="/admin/orders"
                                    class="flex items-center gap-3 rounded-lg border border-slate-200 p-2.5 transition hover:border-blue-300 hover:bg-blue-50"
                                >
                                    <span
                                        class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-lg text-blue-600"
                                        >→</span
                                    >
                                    <span>
                                        <span
                                            class="block text-xs font-bold text-slate-800"
                                            >Semua Pesanan</span
                                        >
                                        <span
                                            class="block text-[10px] text-slate-500"
                                            >Lihat daftar pesanan</span
                                        >
                                    </span>
                                </Link>
                            </div>
                        </section>
                    </div>
                </div>
            </template>

            <!-- =====================================================
                 DASBOR PELANGGAN
            ====================================================== -->
            <template v-else>
                <!-- HEADER PELANGGAN -->
                <div
                    class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm"
                >
                    <div>
                        <p class="text-[11px] font-bold text-blue-600">
                            DASBOR PELANGGAN
                        </p>
                        <h1 class="mt-0.5 text-xl font-bold text-[#172554]">
                            Halo, {{ namaPelanggan }}!
                        </h1>
                        <p class="mt-1 text-xs text-slate-500">
                            Selamat datang kembali di layanan laundry kami.
                        </p>
                    </div>
                    <div
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700"
                    >
                        {{ inisialNama }}
                    </div>
                </div>

                <!-- BANNER -->
                <section
                    class="relative overflow-hidden rounded-xl bg-gradient-to-r from-blue-800 to-blue-500 px-5 py-5 text-white shadow-sm"
                >
                    <div class="relative z-10 max-w-lg">
                        <span
                            class="rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-semibold"
                        >
                            Layanan Laundry Praktis
                        </span>
                        <h2 class="mt-3 text-xl font-extrabold leading-tight">
                            Pakaian Bersih,<br />
                            Hidup Lebih Praktis!
                        </h2>
                        <p
                            class="mt-2 max-w-md text-xs leading-5 text-blue-100"
                        >
                            Pesan layanan laundry dengan mudah dan pantau
                            prosesnya melalui aplikasi.
                        </p>
                        <Link
                            href="/pesanan/buat"
                            class="mt-4 inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-50"
                        >
                            Buat Pesanan Sekarang <span>→</span>
                        </Link>
                    </div>
                    <div
                        class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full border-[22px] border-white/10"
                    ></div>
                    <div
                        class="pointer-events-none absolute -bottom-16 right-20 h-36 w-36 rounded-full bg-white/10"
                    ></div>
                </section>

                <!-- KONTEN DUA KOLOM PELANGGAN -->
                <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-12">
                    <!-- KOLOM KIRI -->
                    <div class="space-y-4 xl:col-span-7">
                        <!-- RIWAYAT PESANAN -->
                        <section
                            class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"
                        >
                            <div
                                class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-4 py-3"
                            >
                                <div>
                                    <h2
                                        class="text-sm font-bold text-[#172554]"
                                    >
                                        Riwayat Pesanan
                                    </h2>
                                    <p class="text-xs text-slate-500">
                                        Daftar pesanan terakhir Anda.
                                    </p>
                                </div>
                                <Link
                                    href="/pesanan"
                                    class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-600 hover:bg-blue-100"
                                >
                                    Lihat Semua
                                </Link>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="laundry-table w-full text-xs">
                                    <thead>
                                        <tr>
                                            <th>Kode Pesanan</th>
                                            <th>Tanggal</th>
                                            <th>Total Harga</th>
                                            <th>Status</th>
                                            <th>Detail</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="order in pesananTerbaru"
                                            :key="order.id"
                                        >
                                            <td
                                                class="whitespace-nowrap font-semibold text-[#172554]"
                                            >
                                                {{ order.kode_pesanan }}
                                            </td>
                                            <td class="whitespace-nowrap">
                                                {{
                                                    tanggalWaktu(
                                                        order.created_at,
                                                    )
                                                }}
                                            </td>
                                            <td
                                                class="whitespace-nowrap font-semibold text-slate-700"
                                            >
                                                {{
                                                    rupiah(
                                                        order.total_harga ?? 0,
                                                    )
                                                }}
                                            </td>
                                            <td>
                                                <span
                                                    class="inline-block whitespace-nowrap rounded-full px-2 py-1 text-[10px] font-semibold"
                                                    :class="
                                                        statusClass(
                                                            order.status,
                                                        )
                                                    "
                                                >
                                                    {{
                                                        statusNama(order.status)
                                                    }}
                                                </span>
                                            </td>
                                            <td>
                                                <Link
                                                    :href="`/pesanan/${order.id}`"
                                                    class="inline-flex rounded-md bg-blue-50 px-2 py-1.5 text-[10px] font-semibold text-blue-600 hover:bg-blue-100"
                                                >
                                                    Detail
                                                </Link>
                                            </td>
                                        </tr>
                                        <tr v-if="pesananTerbaru.length === 0">
                                            <td
                                                colspan="5"
                                                class="py-8 text-center text-xs text-slate-400"
                                            >
                                                Anda belum memiliki riwayat
                                                pesanan.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <!-- PESANAN AKTIF -->
                        <section
                            class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"
                        >
                            <div
                                class="mb-3 flex items-center justify-between gap-2"
                            >
                                <div>
                                    <h2
                                        class="text-sm font-bold text-[#172554]"
                                    >
                                        Pesanan yang Sedang Berjalan
                                    </h2>
                                    <p class="text-xs text-slate-500">
                                        Informasi proses laundry terbaru.
                                    </p>
                                </div>
                                <Link
                                    href="/pesanan"
                                    class="text-xs font-semibold text-blue-600 hover:text-blue-700"
                                >
                                    Lihat Semua
                                </Link>
                            </div>

                            <div
                                v-if="pesananAktif"
                                class="rounded-lg border border-blue-100 bg-blue-50/60 p-3"
                            >
                                <div
                                    class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center"
                                >
                                    <div>
                                        <div
                                            class="flex flex-wrap items-center gap-2"
                                        >
                                            <span
                                                class="rounded-full bg-blue-100 px-2.5 py-1 text-[10px] font-bold text-blue-700"
                                                >Pesanan Aktif</span
                                            >
                                            <span
                                                class="rounded-full px-2.5 py-1 text-[10px] font-semibold"
                                                :class="
                                                    statusClass(
                                                        pesananAktif.status,
                                                    )
                                                "
                                            >
                                                {{
                                                    statusNama(
                                                        pesananAktif.status,
                                                    )
                                                }}
                                            </span>
                                        </div>
                                        <h3
                                            class="mt-2 text-sm font-bold text-[#172554]"
                                        >
                                            {{ pesananAktif.kode_pesanan }}
                                        </h3>
                                        <p class="mt-1 text-xs text-slate-600">
                                            {{
                                                pesananAktif.service
                                                    ?.nama_layanan ?? "-"
                                            }}
                                            <span v-if="pesananAktif.berat_kg">
                                                ·
                                                {{
                                                    pesananAktif.berat_kg
                                                }}
                                                kg</span
                                            >
                                        </p>
                                        <p
                                            class="mt-1 text-[10px] text-slate-400"
                                        >
                                            Tanggal pesanan:
                                            {{
                                                tanggalWaktu(
                                                    pesananAktif.created_at,
                                                )
                                            }}
                                        </p>
                                    </div>
                                    <Link
                                        :href="`/pesanan/${pesananAktif.id}`"
                                        class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-700"
                                    >
                                        Lihat Detail
                                    </Link>
                                </div>
                            </div>

                            <div
                                v-else
                                class="rounded-lg border border-dashed border-slate-300 bg-slate-50 p-6 text-center"
                            >
                                <p class="text-xs font-semibold text-slate-600">
                                    Belum Ada Pesanan Aktif
                                </p>
                                <p class="mt-1 text-[11px] text-slate-400">
                                    Anda belum memiliki pesanan yang sedang
                                    berjalan.
                                </p>
                                <Link
                                    href="/pesanan/buat"
                                    class="mt-3 inline-flex rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-700"
                                >
                                    Buat Pesanan
                                </Link>
                            </div>
                        </section>
                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="space-y-4 xl:col-span-5">
                        <!-- STATISTIK PELANGGAN -->
                        <section>
                            <div class="mb-2">
                                <h2 class="text-sm font-bold text-[#172554]">
                                    Ringkasan Pesanan
                                </h2>
                                <p class="text-xs text-slate-500">
                                    Informasi aktivitas pesanan Anda.
                                </p>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div
                                    class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm"
                                >
                                    <p class="text-xs text-slate-500">
                                        Total Pesanan
                                    </p>
                                    <h3
                                        class="mt-1 text-2xl font-bold text-[#172554]"
                                    >
                                        {{ statistik.total_pesanan ?? 0 }}
                                    </h3>
                                    <p class="mt-1 text-[10px] text-slate-400">
                                        Seluruh pesanan Anda
                                    </p>
                                </div>
                                <div
                                    class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm"
                                >
                                    <p class="text-xs text-slate-500">
                                        Pesanan Aktif
                                    </p>
                                    <h3
                                        class="mt-1 text-2xl font-bold text-blue-600"
                                    >
                                        {{ statistik.pesanan_aktif ?? 0 }}
                                    </h3>
                                    <p class="mt-1 text-[10px] text-slate-400">
                                        Pesanan sedang berjalan
                                    </p>
                                </div>
                            </div>
                        </section>

                        <!-- LAYANAN LAUNDRY -->
                        <section
                            class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"
                        >
                            <div
                                class="mb-3 flex items-center justify-between gap-2"
                            >
                                <div>
                                    <h2
                                        class="text-sm font-bold text-[#172554]"
                                    >
                                        Layanan Laundry
                                    </h2>
                                    <p class="text-xs text-slate-500">
                                        Pilih layanan sesuai kebutuhan.
                                    </p>
                                </div>
                                <Link
                                    href="/pesanan/buat"
                                    class="text-xs font-semibold text-blue-600 hover:text-blue-700"
                                >
                                    Pesan
                                </Link>
                            </div>

                            <div v-if="layanan.length" class="space-y-2">
                                <div
                                    v-for="item in layanan"
                                    :key="item.id"
                                    class="flex items-center justify-between gap-3 rounded-lg border border-slate-200 p-3 transition hover:border-blue-300 hover:bg-blue-50/40"
                                >
                                    <div
                                        class="flex min-w-0 items-center gap-2"
                                    >
                                        <div
                                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600"
                                        >
                                            <svg
                                                class="h-5 w-5"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.7"
                                                    d="M4 7h16M6 7l1 13h10l1-13M9 7V4h6v3m-6 5h6"
                                                />
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <h3
                                                class="truncate text-xs font-bold text-[#172554]"
                                            >
                                                {{ item.nama_layanan }}
                                            </h3>
                                            <p
                                                class="mt-0.5 text-[10px] text-slate-400"
                                            >
                                                Harga per kg
                                            </p>
                                            <p
                                                class="text-xs font-bold text-blue-600"
                                            >
                                                {{
                                                    rupiah(
                                                        item.harga_per_kg ?? 0,
                                                    )
                                                }}
                                            </p>
                                        </div>
                                    </div>
                                    <Link
                                        href="/pesanan/buat"
                                        class="shrink-0 rounded-md bg-blue-600 px-3 py-1.5 text-[10px] font-semibold text-white hover:bg-blue-700"
                                    >
                                        Pesan
                                    </Link>
                                </div>
                            </div>

                            <div
                                v-else
                                class="rounded-lg bg-slate-50 p-6 text-center text-xs text-slate-400"
                            >
                                Belum ada layanan yang tersedia.
                            </div>
                        </section>

                        <!-- TOMBOL PESAN -->
                        <Link
                            href="/pesanan/buat"
                            class="flex items-center justify-between gap-3 rounded-xl bg-blue-600 p-4 text-white transition hover:bg-blue-700"
                        >
                            <div>
                                <p class="text-sm font-bold">
                                    Ingin mencuci pakaian?
                                </p>
                                <p class="mt-1 text-[11px] text-blue-100">
                                    Buat pesanan laundry sekarang.
                                </p>
                            </div>
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/15 text-xl"
                                >→</span
                            >
                        </Link>
                    </div>
                </div>
            </template>
        </div>
    </AppLayout>
</template>
