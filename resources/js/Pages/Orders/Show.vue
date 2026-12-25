<script setup>
import { Head, Link } from "@inertiajs/vue3";
import RincianOngkir from "@/Components/RincianOngkir.vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import { rupiah, tanggalWaktu } from "@/format";

defineProps({
    order: Object,
});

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

function paymentStatusLabel(status) {
    const labels = {
        menunggu_verifikasi: "Menunggu Verifikasi",
        ditolak: "Ditolak",
        lunas: "Lunas",
    };

    return labels[status] ?? status;
}

function paymentStatusClass(status) {
    const classes = {
        menunggu_verifikasi: "bg-blue-100 text-blue-700",
        ditolak: "bg-red-100 text-red-700",
        lunas: "bg-green-100 text-green-700",
    };

    return classes[status] ?? "bg-gray-100 text-gray-600";
}
</script>

<template>
    <Head title="Detail Pesanan" />

    <AppLayout title="Detail Pesanan">
        <div class="mb-6">
            <Link
                href="/pesanan"
                class="text-sm font-medium text-blue-600 hover:underline"
            >
                ← Kembali ke Pesanan Saya
            </Link>

            <h1 class="mt-3 text-2xl font-bold text-gray-800">
                Detail Pesanan
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kode pesanan: {{ order.kode_pesanan }}
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
            <div class="space-y-5 lg:col-span-2">
                <!-- INFORMASI PESANAN -->
                <div class="laundry-card">
                    <div
                        class="mb-4 flex flex-wrap items-center justify-between gap-3"
                    >
                        <h2 class="font-semibold text-gray-800">
                            Informasi Pesanan
                        </h2>

                        <span
                            class="rounded-full px-3 py-1 text-xs font-semibold"
                            :class="statusClass(order.status)"
                        >
                            {{ statusLabel(order.status) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-xs text-gray-500">Layanan</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ order.service?.nama_layanan ?? "-" }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">
                                Harga per Kilogram
                            </p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ rupiah(order.harga_per_kg) }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">
                                Jadwal Penjemputan
                            </p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ tanggalWaktu(order.jadwal_jemput) }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Nomor WhatsApp</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ order.no_whatsapp }}
                            </p>
                        </div>

                        <div class="sm:col-span-2">
                            <p class="text-xs text-gray-500">
                                Alamat Penjemputan
                            </p>
                            <p class="mt-1 text-sm leading-6 text-gray-800">
                                {{ order.alamat_jemput || "Belum diisi" }}
                            </p>
                        </div>
                    </div>
                </div>

                <RincianOngkir :order="order" />

                <!-- INFORMASI PENGANTARAN -->
                <div class="laundry-card">
                    <h2 class="mb-4 font-semibold text-gray-800">
                        Informasi Pengantaran
                    </h2>

                    <div class="space-y-4">
                        <div>
                            <p class="text-xs text-gray-500">
                                Metode Pengantaran
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{
                                    order.metode_pengantaran === "ambil_sendiri"
                                        ? "Ambil Sendiri"
                                        : "Diantar ke Alamat"
                                }}
                            </p>
                        </div>

                        <div v-if="order.metode_pengantaran === 'antar'">
                            <p class="text-xs text-gray-500">
                                Alamat Pengantaran
                            </p>

                            <p class="mt-1 text-sm leading-6 text-gray-800">
                                {{ order.alamat_pengantaran || "Belum diisi" }}
                            </p>
                        </div>

                        <div
                            v-else
                            class="rounded-lg bg-blue-50 p-3 text-sm leading-6 text-blue-700"
                        >
                            Anda memilih untuk mengambil pakaian sendiri di
                            tempat laundry setelah proses selesai.
                        </div>
                    </div>
                </div>

                <!-- RIWAYAT STATUS -->
                <div class="laundry-card">
                    <h2 class="mb-4 font-semibold text-gray-800">
                        Riwayat Status Pesanan
                    </h2>

                    <div
                        v-if="order.status_histories?.length"
                        class="space-y-5"
                    >
                        <div
                            v-for="(history, index) in order.status_histories"
                            :key="history.id"
                            class="relative flex gap-3"
                        >
                            <div class="flex flex-col items-center">
                                <span
                                    class="h-3 w-3 rounded-full bg-blue-600"
                                ></span>

                                <span
                                    v-if="
                                        index !==
                                        order.status_histories.length - 1
                                    "
                                    class="mt-1 h-full min-h-8 w-px bg-blue-200"
                                ></span>
                            </div>

                            <div class="min-w-0 pb-3">
                                <p class="font-semibold text-gray-800">
                                    {{ statusLabel(history.status) }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    {{ tanggalWaktu(history.created_at) }}
                                </p>

                                <p
                                    v-if="history.keterangan"
                                    class="mt-2 text-sm text-gray-600"
                                >
                                    {{ history.keterangan }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <p v-else class="text-sm text-gray-500">
                        Belum ada riwayat status pesanan.
                    </p>
                </div>
            </div>

            <!-- KOLOM KANAN -->
            <div class="space-y-5">
                <!-- RINCIAN BIAYA -->
                <div class="laundry-card">
                    <h2 class="mb-4 font-semibold text-gray-800">
                        Rincian Biaya
                    </h2>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500"> Berat Pakaian </span>

                            <span class="font-medium text-gray-800">
                                {{
                                    order.berat_kg
                                        ? `${order.berat_kg} kg`
                                        : "Belum ditimbang"
                                }}
                            </span>
                        </div>

                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500">Harga / Kg</span>

                            <span class="font-medium text-gray-800">
                                {{ rupiah(order.harga_per_kg) }}
                            </span>
                        </div>

                        <div
                            v-if="order.total_ongkir > 0"
                            class="flex justify-between gap-3"
                        >
                            <span class="text-gray-500">Ongkos Kirim</span>
                            <span class="font-medium text-gray-800">
                                {{ rupiah(order.total_ongkir) }}
                            </span>
                        </div>

                        <div class="border-t border-gray-100 pt-3">
                            <div class="flex justify-between gap-3">
                                <span class="font-semibold text-gray-800">
                                    Total Harga
                                </span>

                                <span class="font-bold text-blue-600">
                                    {{
                                        order.total_harga
                                            ? rupiah(order.total_harga)
                                            : "Belum dihitung"
                                    }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <p
                        class="mt-4 rounded-lg bg-blue-50 p-3 text-xs leading-5 text-blue-700"
                    >
                        Total harga adalah biaya cuci (sesuai berat yang
                        ditimbang admin) ditambah ongkos kirim.
                    </p>
                </div>

                <!-- RIWAYAT PEMBAYARAN -->
                <div class="laundry-card">
                    <div class="mb-4 flex items-center justify-between gap-2">
                        <h2 class="font-semibold text-gray-800">
                            Riwayat Pembayaran
                        </h2>

                        <span
                            class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700"
                        >
                            {{ order.payment?.histories?.length ?? 0 }}
                            Riwayat
                        </span>
                    </div>

                    <div
                        v-if="order.payment?.histories?.length"
                        class="space-y-5"
                    >
                        <div
                            v-for="(history, index) in order.payment.histories"
                            :key="history.id"
                            class="border-l-2 border-blue-200 pl-4"
                        >
                            <div
                                class="flex flex-wrap items-center justify-between gap-2"
                            >
                                <p class="text-sm font-semibold text-gray-800">
                                    Percobaan Pembayaran {{ index + 1 }}
                                </p>

                                <span
                                    class="rounded-full px-3 py-1 text-xs font-semibold"
                                    :class="paymentStatusClass(history.status)"
                                >
                                    {{ paymentStatusLabel(history.status) }}
                                </span>
                            </div>

                            <div class="mt-3 space-y-2 text-sm">
                                <div class="flex justify-between gap-2">
                                    <span class="text-gray-500">Metode</span>

                                    <span class="font-medium text-gray-800">
                                        {{
                                            history.metode_pembayaran ===
                                            "transfer"
                                                ? "Transfer Bank"
                                                : history.metode_pembayaran ===
                                                    "tunai"
                                                  ? "Tunai"
                                                  : "-"
                                        }}
                                    </span>
                                </div>

                                <div class="flex justify-between gap-2">
                                    <span class="text-gray-500">Jumlah</span>

                                    <span class="font-semibold text-gray-800">
                                        {{ rupiah(history.jumlah_bayar) }}
                                    </span>
                                </div>
                            </div>

                            <div v-if="history.bukti_pembayaran" class="mt-3">
                                <p
                                    class="mb-2 text-xs font-medium text-gray-600"
                                >
                                    Bukti Transfer
                                </p>

                                <a
                                    :href="`/pembayaran/riwayat/${history.id}/bukti`"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-block"
                                >
                                    <img
                                        :src="`/pembayaran/riwayat/${history.id}/bukti`"
                                        alt="Bukti pembayaran"
                                        class="max-h-48 w-full rounded-lg border border-gray-200 object-contain"
                                    />
                                </a>
                            </div>

                            <div
                                v-if="
                                    history.status === 'ditolak' &&
                                    history.catatan_admin
                                "
                                class="mt-3 rounded-lg bg-red-50 p-3"
                            >
                                <p class="text-xs font-semibold text-red-700">
                                    Alasan Penolakan
                                </p>

                                <p class="mt-1 text-sm leading-5 text-red-600">
                                    {{ history.catatan_admin }}
                                </p>
                            </div>

                            <div
                                v-if="
                                    index !== order.payment.histories.length - 1
                                "
                                class="mt-5 border-b border-gray-100"
                            ></div>
                        </div>
                    </div>

                    <div v-else class="rounded-lg bg-gray-50 p-4 text-center">
                        <p class="text-sm text-gray-500">
                            Belum ada riwayat pembayaran.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
