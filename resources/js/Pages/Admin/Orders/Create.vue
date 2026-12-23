<script setup>
import { computed, ref, watch } from "vue";
import axios from "axios";
import LokasiPicker from "@/Components/LokasiPicker.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import { rupiah } from "@/format";

const props = defineProps({
    services: {
        type: Array,
        default: () => [],
    },
    lokasiUsaha: { type: Object, default: null },
    mapsKey: String,
});

const form = useForm({
    nama_pelanggan: "",
    service_id: "",
    alamat_jemput: "",
    jadwal_jemput: "",
    no_whatsapp: "",
    metode_pengantaran: "antar",
    alamat_pengantaran: "",
    jemput_latitude: null,
    jemput_longitude: null,
    antar_latitude: null,
    antar_longitude: null,
});

const samaDenganJemput = ref(false);
const ongkir = ref(null);
const menghitung = ref(false);
const galatOngkir = ref("");

let permintaan = 0;
let jeda;

watch(
    () => [
        samaDenganJemput.value,
        form.alamat_jemput,
        form.jemput_latitude,
        form.jemput_longitude,
    ],
    () => {
        if (!samaDenganJemput.value) return;

        form.alamat_pengantaran = form.alamat_jemput;
        form.antar_latitude = form.jemput_latitude;
        form.antar_longitude = form.jemput_longitude;
    },
);

watch(
    () =>
        [
            form.metode_pengantaran,
            form.jemput_latitude,
            form.jemput_longitude,
            form.antar_latitude,
            form.antar_longitude,
        ].join("|"),
    () => {
        clearTimeout(jeda);

        const nomor = ++permintaan;

        ongkir.value = null;
        galatOngkir.value = "";
        menghitung.value = false;

        const antar = form.metode_pengantaran === "antar";

        if (
            (antar && form.antar_latitude === null) ||
            (!antar && form.jemput_latitude === null)
        ) {
            return;
        }

        menghitung.value = true;

        jeda = setTimeout(async () => {
            try {
                const { data } = await axios.post(
                    "/admin/orders/ongkir",
                    form.data(),
                );

                if (nomor === permintaan) {
                    ongkir.value = data;
                }
            } catch (e) {
                if (nomor === permintaan) {
                    galatOngkir.value =
                        Object.values(e.response?.data?.errors ?? {})[0]?.[0] ??
                        "Ongkir gagal dihitung.";
                }
            } finally {
                if (nomor === permintaan) {
                    menghitung.value = false;
                }
            }
        }, 500);
    },
);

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

            <!-- SATU KOTAK UTAMA -->
            <form
                @submit.prevent="submit"
                class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm"
            >
                <div class="divide-y divide-gray-100">
                    <!-- 1. INFORMASI PELANGGAN -->
                    <section class="p-5 sm:p-6">
                        <div class="mb-5">
                            <h2 class="text-lg font-bold text-gray-800">
                                1. Informasi Pelanggan
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                Masukkan identitas pelanggan yang memesan
                                laundry.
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
                                Nama dapat diisi meskipun pelanggan belum
                                memiliki akun.
                            </p>
                        </div>
                    </section>

                    <!-- 2. PILIH LAYANAN -->
                    <section class="p-5 sm:p-6">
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

                                <div
                                    class="flex items-start justify-between gap-3"
                                >
                                    <div>
                                        <h3 class="font-bold text-gray-800">
                                            {{ service.nama_layanan }}
                                        </h3>

                                        <p
                                            class="mt-2 text-sm font-semibold text-blue-600"
                                        >
                                            {{
                                                rupiah(service.harga_per_kg)
                                            }}/kg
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
                    </section>

                    <!-- 3. INFORMASI PENJEMPUTAN -->
                    <section class="p-5 sm:p-6">
                        <div class="mb-5">
                            <h2 class="text-lg font-bold text-gray-800">
                                3. Informasi Penjemputan
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                Masukkan informasi pengambilan pakaian
                                pelanggan.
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
                                <LokasiPicker
                                    v-model:alamat="form.alamat_jemput"
                                    v-model:lat="form.jemput_latitude"
                                    v-model:lng="form.jemput_longitude"
                                    :maps-key="mapsKey"
                                    :usaha="lokasiUsaha"
                                    label="Alamat Penjemputan"
                                />

                                <p class="mt-1 text-xs text-gray-500">
                                    Kosongkan jika pakaian diantar sendiri ke
                                    laundry (ongkir jemput Rp0).
                                </p>

                                <p
                                    v-if="form.errors.jemput_latitude"
                                    class="mt-1 text-sm text-red-600"
                                >
                                    {{ form.errors.jemput_latitude }}
                                </p>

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
                    </section>

                    <!-- 4. METODE PENGANTARAN -->
                    <section class="p-5 sm:p-6">
                        <div class="mb-5">
                            <h2 class="text-lg font-bold text-gray-800">
                                4. Metode Pengantaran
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                Tentukan bagaimana pakaian akan diterima
                                pelanggan.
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
                                    Pelanggan mengambil pakaian langsung di
                                    laundry.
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
                                class="mb-3 flex items-center gap-2 text-sm text-gray-700"
                            >
                                <input
                                    v-model="samaDenganJemput"
                                    type="checkbox"
                                    class="rounded text-blue-600"
                                />
                                Sama dengan alamat penjemputan
                            </label>

                            <LokasiPicker
                                v-if="!samaDenganJemput"
                                v-model:alamat="form.alamat_pengantaran"
                                v-model:lat="form.antar_latitude"
                                v-model:lng="form.antar_longitude"
                                :maps-key="mapsKey"
                                :usaha="lokasiUsaha"
                                huruf="A"
                                warna="#16a34a"
                                label="Alamat Pengantaran"
                            />

                            <p
                                v-if="form.errors.antar_latitude"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ form.errors.antar_latitude }}
                            </p>

                            <p
                                v-if="form.errors.alamat_pengantaran"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ form.errors.alamat_pengantaran }}
                            </p>
                        </div>
                    </section>

                    <!-- RINGKASAN PESANAN -->
                    <section v-if="layananDipilih" class="p-5 sm:p-6">
                        <div
                            class="rounded-lg border border-blue-200 bg-blue-50 p-4"
                        >
                            <h3 class="font-bold text-gray-800">
                                Ringkasan Pesanan
                            </h3>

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
                                    <span class="text-gray-600"
                                        >Harga per kg</span
                                    >

                                    <span class="font-semibold text-blue-700">
                                        {{
                                            rupiah(layananDipilih.harga_per_kg)
                                        }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- ONGKOS KIRIM -->
                    <section class="p-5 sm:p-6" aria-live="polite">
                        <h3 class="mb-3 font-bold text-gray-800">
                            Ongkos Kirim
                        </h3>

                        <p v-if="menghitung" class="text-sm text-gray-500">
                            Menghitung jarak rute...
                        </p>

                        <p v-else-if="galatOngkir" class="text-sm text-red-600">
                            {{ galatOngkir }}
                        </p>

                        <div v-else-if="ongkir" class="space-y-2 text-sm">
                            <div
                                v-if="ongkir.jarak_jemput_km !== null"
                                class="flex justify-between gap-3"
                            >
                                <span class="text-gray-500">
                                    Jemput ({{ ongkir.jarak_jemput_km }} km)
                                </span>

                                <span>
                                    {{ rupiah(ongkir.ongkir_jemput) }}
                                </span>
                            </div>

                            <div
                                v-if="ongkir.jarak_antar_km !== null"
                                class="flex justify-between gap-3"
                            >
                                <span class="text-gray-500">
                                    Antar ({{ ongkir.jarak_antar_km }} km)
                                </span>

                                <span>
                                    {{ rupiah(ongkir.ongkir_antar) }}
                                </span>
                            </div>

                            <div
                                class="flex justify-between gap-3 border-t border-gray-100 pt-2 font-bold"
                            >
                                <span>
                                    Total ongkir ({{
                                        rupiah(ongkir.tarif_per_km)
                                    }}/km)
                                </span>

                                <span class="text-blue-600">
                                    {{ rupiah(ongkir.total_ongkir) }}
                                </span>
                            </div>
                        </div>

                        <p v-else class="text-sm text-gray-500">
                            Tentukan titik pada peta untuk melihat ongkir.
                        </p>
                    </section>
                </div>

                <!-- TOMBOL AKSI -->
                <div
                    class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 bg-gray-50 p-5 sm:flex-row sm:px-6"
                >
                    <Link
                        href="/admin/orders"
                        class="rounded-lg border border-gray-300 bg-white px-6 py-3 text-center text-sm font-semibold text-gray-600 transition hover:bg-gray-100"
                    >
                        Batal
                    </Link>

                    <button
                        type="submit"
                        :disabled="
                            form.processing ||
                            menghitung ||
                            services.length === 0
                        "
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
