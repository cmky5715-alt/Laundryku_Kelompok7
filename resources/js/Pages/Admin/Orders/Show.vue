<script setup>
import { computed } from "vue";
import { Head, Link, useForm, router } from "@inertiajs/vue3";
import RincianOngkir from "@/Components/RincianOngkir.vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import { rupiah, tanggalWaktu } from "@/format";

const props = defineProps({
    order: Object,
});

// Nama pelanggan, mendukung pelanggan yang tidak memiliki akun.
const namaPelanggan = computed(() => {
    return props.order.nama_pelanggan || props.order.user?.name || "-";
});

const formBerat = useForm({
    berat_kg: props.order.berat_kg ?? "",
});

const formStatus = useForm({
    status: "",
    keterangan: "",
});

const formTolak = useForm({
    catatan_admin: "",
});

// Alur status menyesuaikan metode pengantaran pelanggan.
const alur = computed(() => {
    const langkah = {
        sedang_diproses: {
            label: "Selesai",
            value: "selesai",
        },
    };

    if (props.order.metode_pengantaran === "ambil_sendiri") {
        langkah.selesai = {
            label: "Sudah Diambil",
            value: "sudah_diambil",
        };
    } else {
        langkah.selesai = {
            label: "Siap Diantar",
            value: "siap_diantar",
        };

        langkah.siap_diantar = {
            label: "Sudah Diantar",
            value: "sudah_diantar",
        };
    }

    return langkah;
});

const statusBerikutnya = computed(() => {
    return alur.value[props.order.status] ?? null;
});

// Keterangan otomatis berdasarkan status berikutnya.
const keteranganOtomatis = computed(() => {
    const keterangan = {
        selesai: "Pesanan laundry telah selesai diproses.",

        siap_diantar:
            "Pesanan laundry telah selesai diproses dan siap diantarkan kepada pelanggan.",

        sudah_diantar:
            "Pesanan laundry telah berhasil diantarkan kepada pelanggan.",

        sudah_diambil:
            "Pelanggan telah mengambil pakaian langsung di tempat laundry.",
    };

    return keterangan[statusBerikutnya.value?.value] ?? "";
});

const estimasiTotal = computed(() => {
    const berat = Number(formBerat.berat_kg);
    const harga = Number(props.order.harga_per_kg);

    if (!berat || berat <= 0) {
        return 0;
    }

    return Math.round(berat * harga) + Number(props.order.total_ongkir ?? 0);
});

const payment = computed(() => props.order.payment ?? null);

// Bukti transfer terbaru yang sesuai dengan status pembayaran saat ini.
const buktiAktif = computed(() => {
    const cocok = (payment.value?.histories ?? []).filter(
        (h) => h.bukti_pembayaran && h.status === payment.value.status,
    );
    const terbaru = cocok[cocok.length - 1];

    return terbaru ? `/pembayaran/riwayat/${terbaru.id}/bukti` : null;
});

function simpanBerat() {
    formBerat.put(`/admin/orders/${props.order.id}/weight`, {
        preserveScroll: true,
    });
}

function ubahStatus() {
    if (!statusBerikutnya.value) return;

    formStatus.status = statusBerikutnya.value.value;
    formStatus.keterangan = keteranganOtomatis.value;

    formStatus.put(`/admin/orders/${props.order.id}/status`, {
        preserveScroll: true,
        onSuccess: () => {
            formStatus.reset();
        },
    });
}

function setujuiPembayaran() {
    if (!payment.value) return;

    if (!confirm("Apakah Anda yakin ingin menyetujui pembayaran ini?")) {
        return;
    }

    router.patch(
        `/admin/payments/${payment.value.id}/lunas`,
        {},
        {
            preserveScroll: true,
        },
    );
}

function tolakPembayaran() {
    if (!payment.value) return;

    formTolak.patch(`/admin/payments/${payment.value.id}/tolak`, {
        preserveScroll: true,
        onSuccess: () => {
            formTolak.reset();
        },
    });
}

function pembayaranTunai() {
    if (!payment.value) return;

    if (!confirm("Catat pembayaran ini sebagai pembayaran tunai dan lunas?")) {
        return;
    }

    router.patch(
        `/admin/payments/${payment.value.id}/tunai`,
        {},
        {
            preserveScroll: true,
        },
    );
}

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
        belum_bayar: "Belum Dibayar",
        menunggu_verifikasi: "Menunggu Verifikasi",
        lunas: "Lunas",
    };

    return labels[status] ?? status;
}

function paymentStatusClass(status) {
    const classes = {
        belum_bayar: "bg-yellow-100 text-yellow-700",
        menunggu_verifikasi: "bg-blue-100 text-blue-700",
        lunas: "bg-green-100 text-green-700",
    };

    return classes[status] ?? "bg-gray-100 text-gray-600";
}
</script>

<template>
    <Head title="Detail Pesanan Admin" />

    <AppLayout title="Detail Pesanan">
        <div class="mb-6">
            <Link
                href="/admin/orders"
                class="text-sm font-medium text-blue-600 hover:underline"
            >
                ← Kembali ke Daftar Pesanan
            </Link>

            <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Detail Pesanan
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        {{ order.kode_pesanan }}
                    </p>
                </div>

                <span
                    class="rounded-full px-3 py-1 text-xs font-semibold"
                    :class="statusClass(order.status)"
                >
                    {{ statusLabel(order.status) }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
            <div class="space-y-5 lg:col-span-2">
                <!-- INFORMASI PELANGGAN -->
                <div class="laundry-card">
                    <h2 class="mb-4 font-semibold text-gray-800">
                        Informasi Pelanggan
                    </h2>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-xs text-gray-500">Nama Pelanggan</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ namaPelanggan }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Email</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ order.user?.email ?? "-" }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Nomor WhatsApp</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ order.no_whatsapp }}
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

                            <p
                                v-if="!order.alamat_pengantaran"
                                class="mt-2 text-xs text-red-600"
                            >
                                Alamat pengantaran belum tersedia. Pesanan tidak
                                dapat diproses ke status Siap Diantar.
                            </p>
                        </div>

                        <div
                            v-else
                            class="rounded-lg bg-blue-50 p-3 text-sm leading-6 text-blue-700"
                        >
                            Pelanggan akan mengambil pakaian sendiri di tempat
                            laundry setelah proses selesai.
                        </div>
                    </div>
                </div>

                <!-- INFORMASI LAYANAN -->
                <div class="laundry-card">
                    <h2 class="mb-4 font-semibold text-gray-800">
                        Informasi Layanan
                    </h2>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-xs text-gray-500">Jenis Layanan</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ order.service?.nama_layanan ?? "-" }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Harga per Kg</p>
                            <p class="mt-1 font-semibold text-blue-600">
                                {{ rupiah(order.harga_per_kg) }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- FORM BERAT -->
                <div
                    v-if="
                        ['menunggu_penjemputan', 'sedang_diproses'].includes(
                            order.status,
                        )
                    "
                    class="laundry-card"
                >
                    <h2 class="mb-2 font-semibold text-gray-800">
                        Penimbangan Pakaian
                    </h2>

                    <p class="mb-4 text-sm text-gray-500">
                        Masukkan berat pakaian setelah penjemputan. Total harga
                        akan dihitung secara otomatis oleh sistem.
                    </p>

                    <form @submit.prevent="simpanBerat" class="space-y-4">
                        <div>
                            <label for="berat" class="laundry-label">
                                Berat Pakaian (Kg)
                            </label>

                            <input
                                id="berat"
                                v-model="formBerat.berat_kg"
                                type="number"
                                min="0.01"
                                max="1000"
                                step="0.01"
                                class="laundry-input"
                                placeholder="Contoh: 3.50"
                            />

                            <p
                                v-if="formBerat.errors.berat_kg"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ formBerat.errors.berat_kg }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-blue-50 p-4">
                            <p class="text-sm text-blue-700">
                                Perkiraan total harga
                            </p>

                            <p class="mt-1 text-xl font-bold text-blue-700">
                                {{ rupiah(estimasiTotal) }}
                            </p>

                            <p class="mt-1 text-xs text-blue-600">
                                {{ formBerat.berat_kg || 0 }} kg ×
                                {{ rupiah(order.harga_per_kg) }}/kg
                                <span v-if="order.total_ongkir > 0">
                                    + ongkir {{ rupiah(order.total_ongkir) }}
                                </span>
                            </p>
                        </div>

                        <button
                            type="submit"
                            class="laundry-btn"
                            :disabled="formBerat.processing"
                        >
                            {{
                                formBerat.processing
                                    ? "Menyimpan..."
                                    : "Simpan Berat dan Total Harga"
                            }}
                        </button>
                    </form>
                </div>

                <!-- PERBARUI STATUS -->
                <div v-if="statusBerikutnya" class="laundry-card">
                    <h2 class="mb-2 font-semibold text-gray-800">
                        Perbarui Status Pesanan
                    </h2>

                    <p class="mb-4 text-sm text-gray-500">
                        Status berikutnya:
                        <strong>{{ statusBerikutnya.label }}</strong>
                    </p>

                    <div class="space-y-4">
                        <div>
                            <label class="laundry-label">
                                Keterangan Otomatis
                            </label>

                            <div
                                class="rounded-xl border border-blue-100 bg-blue-50 p-4"
                            >
                                <div class="flex items-start gap-3">
                                    <div
                                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-600"
                                    >
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-5 w-5"
                                            viewBox="0 0 20 20"
                                            fill="currentColor"
                                        >
                                            <path
                                                fill-rule="evenodd"
                                                d="M18 10A8 8 0 1 1 2 10a8 8 0 0 1 16 0ZM9 9a1 1 0 0 1 2 0v4a1 1 0 1 1-2 0V9Zm1-5a1 1 0 1 0 0 2 1 1 0 0 0 0-2Z"
                                                clip-rule="evenodd"
                                            />
                                        </svg>
                                    </div>

                                    <p class="text-sm leading-6 text-blue-800">
                                        {{ keteranganOtomatis }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <p
                            v-if="formStatus.errors.status"
                            class="text-sm text-red-600"
                        >
                            {{ formStatus.errors.status }}
                        </p>

                        <p
                            v-if="formStatus.errors.keterangan"
                            class="text-sm text-red-600"
                        >
                            {{ formStatus.errors.keterangan }}
                        </p>

                        <button
                            type="button"
                            @click="ubahStatus"
                            class="laundry-btn"
                            :disabled="formStatus.processing"
                        >
                            {{
                                formStatus.processing
                                    ? "Memperbarui..."
                                    : `Ubah Status ke ${statusBerikutnya.label}`
                            }}
                        </button>
                    </div>
                </div>

                <!-- VERIFIKASI PEMBAYARAN -->
                <div v-if="payment" class="laundry-card">
                    <div
                        class="mb-4 flex flex-wrap items-center justify-between gap-3"
                    >
                        <h2 class="font-semibold text-gray-800">
                            Verifikasi Pembayaran
                        </h2>

                        <span
                            class="rounded-full px-3 py-1 text-xs font-semibold"
                            :class="paymentStatusClass(payment.status)"
                        >
                            {{ paymentStatusLabel(payment.status) }}
                        </span>
                    </div>

                    <div class="space-y-3 rounded-xl bg-gray-50 p-4 text-sm">
                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500">Kode Pembayaran</span>
                            <span class="font-semibold text-gray-800">
                                {{ payment.kode_pembayaran }}
                            </span>
                        </div>

                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500">Jumlah Tagihan</span>
                            <span class="font-bold text-blue-600">
                                {{ rupiah(payment.jumlah_bayar) }}
                            </span>
                        </div>

                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500">Metode Pembayaran</span>
                            <span class="font-medium text-gray-800">
                                {{
                                    payment.metode_pembayaran === "transfer"
                                        ? "Transfer Bank"
                                        : payment.metode_pembayaran === "tunai"
                                          ? "Tunai"
                                          : "Belum dipilih"
                                }}
                            </span>
                        </div>

                        <div
                            v-if="payment.tanggal_bayar"
                            class="flex justify-between gap-3"
                        >
                            <span class="text-gray-500">
                                Tanggal Pembayaran
                            </span>
                            <span class="font-medium text-gray-800">
                                {{ tanggalWaktu(payment.tanggal_bayar) }}
                            </span>
                        </div>

                        <div
                            v-if="payment.diverifikasi_pada"
                            class="flex justify-between gap-3"
                        >
                            <span class="text-gray-500">
                                Tanggal Verifikasi
                            </span>
                            <span class="font-medium text-gray-800">
                                {{ tanggalWaktu(payment.diverifikasi_pada) }}
                            </span>
                        </div>
                    </div>

                    <!-- BUKTI TRANSFER -->
                    <div v-if="buktiAktif" class="mt-4">
                        <p class="mb-2 text-sm font-semibold text-gray-800">
                            Bukti Transfer
                        </p>

                        <a
                            :href="buktiAktif"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="Klik untuk memperbesar"
                        >
                            <img
                                :src="buktiAktif"
                                alt="Bukti transfer pelanggan"
                                class="max-h-96 w-full rounded-lg border border-gray-200 bg-gray-50 object-contain"
                            />
                        </a>
                    </div>

                    <!-- ALASAN PENOLAKAN -->
                    <div
                        v-if="
                            payment.status === 'belum_bayar' &&
                            payment.catatan_admin
                        "
                        class="mt-4 rounded-lg bg-red-50 p-3"
                    >
                        <p class="text-sm font-semibold text-red-700">
                            Pembayaran Sebelumnya Ditolak
                        </p>

                        <p class="mt-1 text-sm text-red-600">
                            {{ payment.catatan_admin }}
                        </p>
                    </div>

                    <!-- VERIFIKASI TRANSFER -->
                    <div
                        v-if="payment.status === 'menunggu_verifikasi'"
                        class="mt-5 space-y-4"
                    >
                        <div
                            class="rounded-lg bg-blue-50 p-3 text-sm text-blue-700"
                        >
                            Pelanggan telah mengunggah bukti transfer. Silakan
                            periksa bukti pembayaran sebelum menyetujui.
                        </div>

                        <button
                            type="button"
                            @click="setujuiPembayaran"
                            class="w-full rounded-lg bg-green-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-green-700"
                        >
                            Setujui Pembayaran
                        </button>

                        <form
                            @submit.prevent="tolakPembayaran"
                            class="space-y-3 border-t border-gray-100 pt-4"
                        >
                            <div>
                                <label
                                    for="catatan_admin"
                                    class="laundry-label"
                                >
                                    Alasan Penolakan
                                </label>

                                <textarea
                                    id="catatan_admin"
                                    v-model="formTolak.catatan_admin"
                                    rows="3"
                                    maxlength="500"
                                    required
                                    class="laundry-input"
                                    placeholder="Contoh: Bukti transfer tidak sesuai dengan jumlah tagihan."
                                ></textarea>

                                <p
                                    v-if="formTolak.errors.catatan_admin"
                                    class="mt-1 text-sm text-red-600"
                                >
                                    {{ formTolak.errors.catatan_admin }}
                                </p>
                            </div>

                            <button
                                type="submit"
                                class="w-full rounded-lg bg-red-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-red-700"
                                :disabled="formTolak.processing"
                            >
                                {{
                                    formTolak.processing
                                        ? "Memproses..."
                                        : "Tolak Pembayaran"
                                }}
                            </button>
                        </form>
                    </div>

                    <!-- PEMBAYARAN BELUM DILAKUKAN -->
                    <div
                        v-else-if="payment.status === 'belum_bayar'"
                        class="mt-5 space-y-3"
                    >
                        <p class="text-sm text-gray-500">
                            Pelanggan belum menyelesaikan pembayaran. Admin
                            dapat mencatat pembayaran tunai jika pelanggan
                            membayar secara langsung.
                        </p>

                        <button
                            type="button"
                            @click="pembayaranTunai"
                            class="w-full rounded-lg bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
                        >
                            Catat Pembayaran Tunai
                        </button>
                    </div>

                    <!-- PEMBAYARAN LUNAS -->
                    <div
                        v-else-if="payment.status === 'lunas'"
                        class="mt-5 rounded-lg bg-green-50 p-4 text-center"
                    >
                        <p class="font-semibold text-green-700">
                            Pembayaran Telah Lunas
                        </p>

                        <p class="mt-1 text-sm text-green-600">
                            Pembayaran pesanan ini sudah berhasil dicatat.
                        </p>
                    </div>
                </div>

                <div v-else class="laundry-card">
                    <h2 class="mb-2 font-semibold text-gray-800">
                        Verifikasi Pembayaran
                    </h2>

                    <p class="text-sm text-gray-500">
                        Data pembayaran belum tersedia. Silakan masukkan berat
                        pakaian dan simpan agar sistem membuat tagihan otomatis.
                    </p>
                </div>
            </div>

            <!-- KOLOM KANAN -->
            <div class="space-y-5">
                <!-- RINCIAN PEMBAYARAN -->
                <div class="laundry-card">
                    <h2 class="mb-4 font-semibold text-gray-800">
                        Rincian Pembayaran
                    </h2>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500">Berat</span>
                            <span class="font-medium">
                                {{
                                    order.berat_kg
                                        ? `${order.berat_kg} kg`
                                        : "Belum ditimbang"
                                }}
                            </span>
                        </div>

                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500">Harga / Kg</span>
                            <span class="font-medium">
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
                                <span class="font-semibold">Total</span>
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
                </div>

                <!-- RIWAYAT PEMBAYARAN -->
                <div class="laundry-card">
                    <h2 class="mb-4 font-semibold text-gray-800">
                        Riwayat Pembayaran
                    </h2>

                    <div v-if="payment?.histories?.length" class="space-y-5">
                        <div
                            v-for="(history, index) in payment.histories"
                            :key="history.id"
                            class="border-l-2 border-blue-200 pl-4"
                        >
                            <div
                                class="flex flex-wrap items-center justify-between gap-2"
                            >
                                <p class="text-sm font-semibold text-gray-800">
                                    Percobaan {{ index + 1 }}
                                </p>

                                <span
                                    class="rounded-full px-3 py-1 text-xs font-semibold"
                                    :class="{
                                        'bg-blue-100 text-blue-700':
                                            history.status ===
                                            'menunggu_verifikasi',
                                        'bg-red-100 text-red-700':
                                            history.status === 'ditolak',
                                        'bg-green-100 text-green-700':
                                            history.status === 'lunas',
                                    }"
                                >
                                    {{
                                        history.status === "menunggu_verifikasi"
                                            ? "Menunggu Verifikasi"
                                            : history.status === "ditolak"
                                              ? "Ditolak"
                                              : history.status === "lunas"
                                                ? "Lunas"
                                                : history.status
                                    }}
                                </span>
                            </div>

                            <div class="mt-2 space-y-1 text-sm">
                                <p class="text-gray-600">
                                    Metode:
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
                                </p>

                                <p class="text-gray-600">
                                    Jumlah:
                                    <span class="font-semibold text-gray-800">
                                        {{ rupiah(history.jumlah_bayar) }}
                                    </span>
                                </p>
                            </div>

                            <div v-if="history.bukti_pembayaran" class="mt-3">
                                <a
                                    :href="`/pembayaran/riwayat/${history.id}/bukti`"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-block"
                                >
                                    <img
                                        :src="`/pembayaran/riwayat/${history.id}/bukti`"
                                        alt="Bukti transfer pelanggan"
                                        class="max-h-48 rounded-lg border border-gray-200 object-contain"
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

                                <p class="mt-1 text-sm text-red-600">
                                    {{ history.catatan_admin }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <p v-else class="text-sm text-gray-500">
                        Belum ada riwayat pembayaran.
                    </p>
                </div>

                <!-- RIWAYAT STATUS -->
                <div class="laundry-card">
                    <h2 class="mb-4 font-semibold text-gray-800">
                        Riwayat Status
                    </h2>

                    <div class="space-y-4">
                        <div
                            v-for="history in order.status_histories"
                            :key="history.id"
                            class="border-l-2 border-blue-200 pl-3"
                        >
                            <p class="text-sm font-semibold text-gray-800">
                                {{ statusLabel(history.status) }}
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                {{ tanggalWaktu(history.created_at) }}
                            </p>

                            <p
                                v-if="history.keterangan"
                                class="mt-1 text-xs text-gray-600"
                            >
                                {{ history.keterangan }}
                            </p>
                        </div>

                        <p
                            v-if="!order.status_histories?.length"
                            class="text-sm text-gray-400"
                        >
                            Belum ada riwayat status.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
