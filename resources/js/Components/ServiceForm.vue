<script setup>
import { ref, watch, onBeforeUnmount } from "vue";
import { Link, useForm } from "@inertiajs/vue3";
import axios from "axios";

const props = defineProps({
    service: {
        type: Object,
        default: null,
    },
});

const form = useForm({
    nama_layanan: props.service?.nama_layanan ?? "",
    harga_per_kg: props.service?.harga_per_kg ?? "",
    deskripsi: props.service?.deskripsi ?? "",
    is_active: props.service?.is_active ?? true,
});

const namaStatus = ref("");
const memeriksaNama = ref(false);

let timer = null;
let controller = null;

watch(
    () => form.nama_layanan,
    (nilai) => {
        clearTimeout(timer);

        if (controller) {
            controller.abort();
        }

        namaStatus.value = "";
        memeriksaNama.value = false;

        if (!nilai.trim()) {
            return;
        }

        memeriksaNama.value = true;

        timer = setTimeout(async () => {
            controller = new AbortController();

            try {
                const { data } = await axios.get("/services/cek-nama", {
                    params: {
                        nama_layanan: nilai.trim(),
                        abaikan: props.service?.id,
                    },
                    signal: controller.signal,
                });

                namaStatus.value = data.tersedia ? "ok" : "dipakai";
                memeriksaNama.value = false;
            } catch (error) {
                if (!axios.isCancel(error)) {
                    namaStatus.value = "";
                    memeriksaNama.value = false;
                }
            }
        }, 400);
    },
);

onBeforeUnmount(() => {
    clearTimeout(timer);

    if (controller) {
        controller.abort();
    }
});

function submit() {
    if (props.service) {
        form.put(`/services/${props.service.id}`);
    } else {
        form.post("/services");
    }
}
</script>

<template>
    <form @submit.prevent="submit" class="laundry-card max-w-2xl space-y-5">
        <div>
            <label class="laundry-label" for="nama_layanan">
                Nama Layanan
            </label>

            <input
                id="nama_layanan"
                v-model="form.nama_layanan"
                type="text"
                maxlength="100"
                class="laundry-input"
                placeholder="Contoh: Cuci Kering"
            />

            <p v-if="memeriksaNama" class="mt-1 text-xs text-gray-500">
                Memeriksa nama layanan...
            </p>

            <p v-if="namaStatus === 'ok'" class="mt-1 text-xs text-green-600">
                Nama layanan tersedia.
            </p>

            <p
                v-if="namaStatus === 'dipakai'"
                class="mt-1 text-xs text-red-600"
            >
                Nama layanan sudah digunakan.
            </p>

            <p
                v-if="form.errors.nama_layanan"
                class="mt-1 text-xs text-red-600"
            >
                {{ form.errors.nama_layanan }}
            </p>
        </div>

        <div>
            <label class="laundry-label" for="harga_per_kg">
                Harga per Kilogram (Rp)
            </label>

            <input
                id="harga_per_kg"
                v-model="form.harga_per_kg"
                type="number"
                min="1"
                max="10000000"
                class="laundry-input"
                placeholder="Contoh: 5000"
            />

            <p class="mt-1 text-xs text-gray-500">
                Masukkan harga untuk setiap kilogram pakaian.
            </p>

            <p
                v-if="form.errors.harga_per_kg"
                class="mt-1 text-xs text-red-600"
            >
                {{ form.errors.harga_per_kg }}
            </p>
        </div>

        <div>
            <label class="laundry-label" for="deskripsi">
                Deskripsi Layanan
            </label>

            <textarea
                id="deskripsi"
                v-model="form.deskripsi"
                rows="4"
                maxlength="1000"
                class="laundry-input"
                placeholder="Jelaskan layanan laundry..."
            ></textarea>

            <p v-if="form.errors.deskripsi" class="mt-1 text-xs text-red-600">
                {{ form.errors.deskripsi }}
            </p>
        </div>

        <div>
            <label class="laundry-label"> Status Layanan </label>

            <label class="flex items-center gap-3 cursor-pointer">
                <input
                    v-model="form.is_active"
                    type="checkbox"
                    class="h-4 w-4 rounded border-gray-300 text-blue-600"
                />

                <span class="text-sm text-gray-700">
                    Aktif dan dapat dipilih pelanggan
                </span>
            </label>

            <p v-if="form.errors.is_active" class="mt-1 text-xs text-red-600">
                {{ form.errors.is_active }}
            </p>
        </div>

        <div class="flex flex-wrap gap-2 border-t border-gray-100 pt-4">
            <button
                type="submit"
                class="laundry-btn"
                :disabled="
                    form.processing || namaStatus === 'dipakai' || memeriksaNama
                "
            >
                {{ form.processing ? "Menyimpan..." : "Simpan Layanan" }}
            </button>

            <Link href="/services" class="laundry-btn-light"> Batal </Link>
        </div>
    </form>
</template>
