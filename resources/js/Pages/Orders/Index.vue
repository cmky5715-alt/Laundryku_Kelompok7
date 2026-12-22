<script setup>
import { Head, Link, router } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import Pagination from "@/Components/Pagination.vue";
import { rupiah, tanggalWaktu } from "@/format";

defineProps({
    orders: Object,
});

function statusClass(status) {
    const classes = {
        menunggu_penjemputan: "bg-yellow-100 text-yellow-700",
        sedang_diproses: "bg-blue-100 text-blue-700",
        selesai: "bg-purple-100 text-purple-700",
        siap_diantar: "bg-indigo-100 text-indigo-700",
        sudah_diantar: "bg-green-100 text-green-700",
    };

    return classes[status] ?? "bg-gray-100 text-gray-600";
}

function statusLabel(status) {
    const labels = {
        menunggu_penjemputan: "Menunggu Penjemputan",
        sedang_diproses: "Sedang Diproses",
        selesai: "Selesai",
        siap_diantar: "Siap Diantar",
        sudah_diantar: "Sudah Diantar",
    };

    return labels[status] ?? status;
}

function pembayaranClass(status) {
    const classes = {
        belum_bayar: "bg-yellow-100 text-yellow-700",
        menunggu_verifikasi: "bg-blue-100 text-blue-700",
        lunas: "bg-green-100 text-green-700",
    };

    return classes[status] ?? "bg-gray-100 text-gray-600";
}

function pembayaranLabel(status) {
    const labels = {
        belum_bayar: "Belum Bayar",
        menunggu_verifikasi: "Menunggu Verifikasi",
        lunas: "Lunas",
    };

    return labels[status] ?? "Belum Tersedia";
}

// Customer mengunggah bukti transfer langsung dari riwayat pesanan.
function uploadBukti(event, payment) {
    const file = event.target.files[0];

    if (!file) return;

    const allowedTypes = ["image/jpeg", "image/png"];

    if (!allowedTypes.includes(file.type)) {
        alert("Format file harus JPG, JPEG, atau PNG.");
        event.target.value = "";
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        alert("Ukuran bukti pembayaran maksimal 2 MB.");
        event.target.value = "";
        return;
    }

    const formData = new FormData();
    formData.append("bukti_pembayaran", file);

    router.post(`/pembayaran/${payment.id}/bukti`, formData, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            event.target.value = "";
        },
        onError: () => {
            event.target.value = "";
        },
    });
}
</script>

<template>
    <Head title="Pesanan Saya" />

    <AppLayout title="Pesanan Saya">
        <div
            class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
        >
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Pesanan Saya</h1>

                <p class="mt-1 text-sm text-gray-500">
                    Pantau proses pesanan dan lakukan pembayaran laundry Anda.
                </p>
            </div>

            <Link href="/pesanan/buat" class="laundry-btn text-center">
                + Buat Pesanan
            </Link>
        </div>

        <div class="laundry-card overflow-x-auto p-0">
            <table class="laundry-table min-w-full">
                <thead>
                    <tr>
                        <th class="px-5 py-4 text-left">Kode Pesanan</th>
                        <th class="px-5 py-4 text-left">Layanan</th>
                        <th class="px-5 py-4 text-left">Jadwal Jemput</th>
                        <th class="px-5 py-4 text-left">Berat</th>
                        <th class="px-5 py-4 text-left">Total Harga</th>
                        <th class="px-5 py-4 text-left">Status Pesanan</th>
                        <th class="px-5 py-4 text-left">Pembayaran</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <tr v-for="order in orders.data" :key="order.id">
                        <td class="px-5 py-4 font-semibold text-gray-800">
                            {{ order.kode_pesanan }}
                        </td>

                        <td class="px-5 py-4">
                            {{ order.service?.nama_layanan ?? "-" }}
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap">
                            {{ tanggalWaktu(order.jadwal_jemput) }}
                        </td>

                        <td class="px-5 py-4">
                            {{
                                order.berat_kg
                                    ? `${order.berat_kg} kg`
                                    : "Belum ditimbang"
                            }}
                        </td>

                        <td
                            class="px-5 py-4 font-semibold text-blue-600 whitespace-nowrap"
                        >
                            {{
                                order.total_harga !== null
                                    ? rupiah(order.total_harga)
                                    : "Menunggu penimbangan"
                            }}
                        </td>

                        <td class="px-5 py-4">
                            <span
                                class="rounded-full px-3 py-1 text-xs font-semibold whitespace-nowrap"
                                :class="statusClass(order.status)"
                            >
                                {{ statusLabel(order.status) }}
                            </span>
                        </td>

                        <!-- Informasi dan aksi pembayaran -->
                        <td class="px-5 py-4">
                            <div
                                v-if="order.payment"
                                class="min-w-40 space-y-2"
                            >
                                <span
                                    class="inline-block rounded-full px-3 py-1 text-xs font-semibold whitespace-nowrap"
                                    :class="
                                        pembayaranClass(order.payment.status)
                                    "
                                >
                                    {{ pembayaranLabel(order.payment.status) }}
                                </span>

                                <p class="text-sm font-semibold text-gray-700">
                                    {{ rupiah(order.payment.jumlah_bayar) }}
                                </p>

                                <!-- Belum bayar atau bukti sebelumnya ditolak -->
                                <div
                                    v-if="
                                        order.status === 'selesai' &&
                                        order.payment.status === 'belum_bayar'
                                    "
                                    class="space-y-1"
                                >
                                    <label
                                        class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-blue-700"
                                    >
                                        <span>
                                            {{
                                                order.payment.catatan_admin
                                                    ? "Unggah Ulang"
                                                    : "Bayar Sekarang"
                                            }}
                                        </span>

                                        <input
                                            type="file"
                                            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                            class="hidden"
                                            @change="
                                                uploadBukti(
                                                    $event,
                                                    order.payment,
                                                )
                                            "
                                        />
                                    </label>

                                    <p
                                        v-if="order.payment.catatan_admin"
                                        class="max-w-48 text-xs text-red-600"
                                    >
                                        Alasan penolakan:
                                        {{ order.payment.catatan_admin }}
                                    </p>
                                </div>

                                <!-- Menunggu verifikasi -->
                                <p
                                    v-else-if="
                                        order.payment.status ===
                                        'menunggu_verifikasi'
                                    "
                                    class="text-xs text-blue-600"
                                >
                                    Bukti transfer sedang diperiksa admin.
                                </p>

                                <!-- Pembayaran lunas -->
                                <p
                                    v-else-if="order.payment.status === 'lunas'"
                                    class="text-xs font-medium text-green-600"
                                >
                                    <i class="mr-1">✓</i>
                                    Pembayaran berhasil.
                                </p>
                            </div>

                            <span v-else class="text-xs text-gray-400">
                                Belum tersedia
                            </span>
                        </td>

                        <td class="px-5 py-4 text-center">
                            <Link
                                :href="`/pesanan/${order.id}`"
                                class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-600 hover:bg-blue-100"
                            >
                                Detail
                            </Link>
                        </td>
                    </tr>

                    <tr v-if="!orders.data.length">
                        <td
                            colspan="8"
                            class="px-5 py-10 text-center text-gray-400"
                        >
                            Anda belum memiliki pesanan laundry.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :links="orders.links" />
    </AppLayout>
</template>
