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
    service_id: "",
    alamat_jemput: "",
    jadwal_jemput: "",
    no_whatsapp: "",
    metode_pengantaran: "antar",
    alamat_pengantaran: "",
});

// Waktu minimal adalah satu jam dari sekarang.
const waktuMinimal = computed(() => {
    const waktu = new Date(Date.now() + 60 * 60 * 1000);
    waktu.setMinutes(waktu.getMinutes() - waktu.getTimezoneOffset());
    return waktu.toISOString().slice(0, 16);
});

const layananDipilih = computed(() => {
    return props.services.find(
        (service) => String(service.id) === String(form.service_id),
    );
});

function submit() {
    form.post("/pesanan", {
        preserveScroll: true,
        onSuccess: () => {
            form.reset(
                "service_id",
                "alamat_jemput",
                "jadwal_jemput",
                "no_whatsapp",
                "alamat_pengantaran",
            );

            form.metode_pengantaran = "antar";
        },
    });
}
</script>

<template>
    <Head title="Buat Pesanan" />

    <AppLayout title="Buat Pesanan">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Buat Pesanan Laundry
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Pilih layanan dan isi informasi penjemputan serta pengantaran
                pakaian.
            </p>
        </div>

        <div class="max-w-3xl space-y-5">
            <!-- PILIH LAYANAN -->
            <div class="laundry-card">
                <h2 class="mb-4 font-semibold text-gray-800">
                    1. Pilih Layanan Laundry
                </h2>

                <div v-if="services.length" class="space-y-3">
                    <label
                        v-for="service in services"
                        :key="service.id"
                        class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                        :class="
                            String(form.service_id) === String(service.id)
                                ? 'border-blue-500 bg-blue-50'
                                : 'border-gray-200 hover:border-blue-300'
                        "
                    >
                        <input
                            v-model="form.service_id"
                            type="radio"
                            :value="String(service.id)"
                            class="mt-1 text-blue-600"
                        />

                        <div class="min-w-0 flex-1">
                            <div
                                class="flex flex-wrap items-center justify-between gap-2"
                            >
                                <span class="font-semibold text-gray-800">
                                    {{ service.nama_layanan }}
                                </span>

                                <span class="font-bold text-blue-600">
                                    {{ rupiah(service.harga_per_kg) }}/kg
                                </span>
                            </div>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ service.deskripsi || "Layanan laundry." }}
                            </p>
                        </div>
                    </label>
                </div>

                <p v-else class="text-sm text-gray-500">
                    Belum ada layanan aktif. Silakan hubungi admin.
                </p>

                <p
                    v-if="form.errors.service_id"
                    class="mt-2 text-sm text-red-600"
                >
                    {{ form.errors.service_id }}
                </p>
            </div>

            <!-- RINGKASAN LAYANAN -->
            <div v-if="layananDipilih" class="laundry-card">
                <h2 class="mb-3 font-semibold text-gray-800">
                    Ringkasan Layanan
                </h2>

                <div class="flex items-center justify-between gap-3">
                    <span class="text-sm text-gray-600">
                        {{ layananDipilih.nama_layanan }}
                    </span>

                    <span class="font-bold text-blue-600">
                        {{ rupiah(layananDipilih.harga_per_kg) }}/kg
                    </span>
                </div>

                <p class="mt-3 text-xs leading-5 text-gray-500">
                    Total pembayaran akan dihitung setelah admin menimbang
                    pakaian. Anda tidak perlu memasukkan berat pakaian sekarang.
                </p>
            </div>

            <!-- INFORMASI PENJEMPUTAN -->
            <div class="laundry-card space-y-5">
                <h2 class="font-semibold text-gray-800">
                    2. Informasi Penjemputan
                </h2>

                <div>
                    <label for="alamat" class="laundry-label">
                        Alamat Penjemputan
                        <span class="text-xs font-normal text-gray-400">
                            (Opsional)
                        </span>
                    </label>

                    <textarea
                        id="alamat"
                        v-model="form.alamat_jemput"
                        rows="4"
                        maxlength="2000"
                        class="laundry-input"
                        placeholder="Masukkan alamat penjemputan pakaian jika diperlukan..."
                    ></textarea>

                    <p class="mt-1 text-xs text-gray-500">
                        Anda boleh mengosongkan alamat dan menginformasikannya
                        kepada admin nanti.
                    </p>

                    <p
                        v-if="form.errors.alamat_jemput"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ form.errors.alamat_jemput }}
                    </p>
                </div>

                <div>
                    <label for="jadwal" class="laundry-label">
                        Jadwal Penjemputan
                        <span class="text-xs font-normal text-gray-400">
                            (Opsional)
                        </span>
                    </label>

                    <input
                        id="jadwal"
                        v-model="form.jadwal_jemput"
                        type="datetime-local"
                        :min="waktuMinimal"
                        class="laundry-input"
                    />

                    <p class="mt-1 text-xs text-gray-500">
                        Jadwal dapat dikosongkan jika belum menentukan waktu
                        penjemputan.
                    </p>

                    <p
                        v-if="form.errors.jadwal_jemput"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ form.errors.jadwal_jemput }}
                    </p>
                </div>

                <div>
                    <label for="whatsapp" class="laundry-label">
                        Nomor WhatsApp Aktif
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        id="whatsapp"
                        v-model="form.no_whatsapp"
                        type="tel"
                        maxlength="20"
                        required
                        class="laundry-input"
                        placeholder="Contoh: 081234567890"
                    />

                    <p class="mt-1 text-xs text-gray-500">
                        Nomor ini digunakan admin untuk menghubungi Anda dan
                        mengirimkan informasi tagihan laundry.
                    </p>

                    <p
                        v-if="form.errors.no_whatsapp"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ form.errors.no_whatsapp }}
                    </p>
                </div>
            </div>

            <!-- METODE PENGANTARAN -->
            <div class="laundry-card space-y-5">
                <div>
                    <h2 class="font-semibold text-gray-800">
                        3. Metode Pengantaran
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Tentukan bagaimana pakaian akan diterima setelah proses
                        laundry selesai.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <label
                        class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                        :class="
                            form.metode_pengantaran === 'antar'
                                ? 'border-blue-500 bg-blue-50'
                                : 'border-gray-200 hover:border-blue-300'
                        "
                    >
                        <input
                            v-model="form.metode_pengantaran"
                            type="radio"
                            value="antar"
                            class="mt-1 text-blue-600"
                        />

                        <div>
                            <p class="font-semibold text-gray-800">
                                Diantar ke Alamat
                            </p>

                            <p class="mt-1 text-xs leading-5 text-gray-500">
                                Pakaian akan diantarkan ke alamat yang Anda
                                masukkan.
                            </p>
                        </div>
                    </label>

                    <label
                        class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                        :class="
                            form.metode_pengantaran === 'ambil_sendiri'
                                ? 'border-blue-500 bg-blue-50'
                                : 'border-gray-200 hover:border-blue-300'
                        "
                    >
                        <input
                            v-model="form.metode_pengantaran"
                            type="radio"
                            value="ambil_sendiri"
                            class="mt-1 text-blue-600"
                        />

                        <div>
                            <p class="font-semibold text-gray-800">
                                Ambil Sendiri
                            </p>

                            <p class="mt-1 text-xs leading-5 text-gray-500">
                                Anda mengambil pakaian langsung di tempat
                                laundry setelah selesai.
                            </p>
                        </div>
                    </label>
                </div>

                <p
                    v-if="form.errors.metode_pengantaran"
                    class="text-sm text-red-600"
                >
                    {{ form.errors.metode_pengantaran }}
                </p>

                <!-- Alamat hanya muncul jika memilih antar -->
                <div v-if="form.metode_pengantaran === 'antar'">
                    <label for="alamat_pengantaran" class="laundry-label">
                        Alamat Pengantaran
                        <span class="text-red-500">*</span>
                    </label>

                    <textarea
                        id="alamat_pengantaran"
                        v-model="form.alamat_pengantaran"
                        rows="4"
                        maxlength="2000"
                        required
                        class="laundry-input"
                        placeholder="Masukkan alamat lengkap tujuan pengantaran pakaian..."
                    ></textarea>

                    <p class="mt-1 text-xs text-gray-500">
                        Alamat ini digunakan untuk mengantarkan pakaian setelah
                        proses laundry selesai. Alamat ini berbeda dari alamat
                        penjemputan.
                    </p>

                    <p
                        v-if="form.errors.alamat_pengantaran"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ form.errors.alamat_pengantaran }}
                    </p>
                </div>

                <div
                    v-else
                    class="rounded-xl border border-blue-100 bg-blue-50 p-4"
                >
                    <p class="text-sm font-semibold text-blue-800">
                        Pengambilan langsung di tempat laundry
                    </p>

                    <p class="mt-1 text-sm leading-5 text-blue-700">
                        Setelah status pesanan menjadi selesai, admin akan
                        memperbarui status menjadi sudah diambil ketika Anda
                        telah mengambil pakaian.
                    </p>
                </div>
            </div>

            <!-- TOMBOL -->
            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    @click="submit"
                    :disabled="form.processing || !services.length"
                    class="laundry-btn disabled:cursor-not-allowed disabled:opacity-50"
                >
                    {{
                        form.processing ? "Mengirim Pesanan..." : "Buat Pesanan"
                    }}
                </button>

                <Link href="/pesanan" class="laundry-btn-light"> Batal </Link>
            </div>
        </div>
    </AppLayout>
</template>
