<script setup>
import { computed } from "vue";
import { rupiah } from "@/format";

const props = defineProps({ order: { type: Object, required: true } });

const baris = computed(() => {
    const o = props.order;

    return [
        { nama: "Penjemputan", lat: o.jemput_latitude, lng: o.jemput_longitude, jarak: o.jarak_jemput_km, biaya: o.ongkir_jemput },
        { nama: "Pengantaran", lat: o.antar_latitude, lng: o.antar_longitude, jarak: o.jarak_antar_km, biaya: o.ongkir_antar },
    ].filter((b) => b.jarak !== null && b.jarak !== undefined);
});
</script>

<template>
    <div v-if="baris.length" class="laundry-card">
        <h2 class="mb-4 font-semibold text-gray-800">Ongkos Kirim</h2>
        <div class="space-y-3 text-sm">
            <div v-for="b in baris" :key="b.nama">
                <div class="flex justify-between gap-3">
                    <span class="text-gray-500">{{ b.nama }} ({{ b.jarak }} km)</span>
                    <span class="font-medium text-gray-800">{{ rupiah(b.biaya) }}</span>
                </div>
                <a
                    :href="`https://www.google.com/maps/search/?api=1&query=${b.lat},${b.lng}`"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="text-xs text-blue-600 hover:underline"
                >
                    Buka di Google Maps
                </a>
            </div>
            <div class="flex justify-between gap-3 border-t border-gray-100 pt-3">
                <span class="font-semibold text-gray-800">Total ongkir</span>
                <span class="font-bold text-blue-600">{{ rupiah(order.total_ongkir) }}</span>
            </div>
            <p class="text-xs text-gray-500">
                Tarif {{ rupiah(order.tarif_per_km) }}/km. Ongkir masuk ke total tagihan setelah pakaian ditimbang.
            </p>
        </div>
    </div>
</template>
