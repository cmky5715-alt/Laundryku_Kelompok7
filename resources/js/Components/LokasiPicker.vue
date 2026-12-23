<script setup>
import { onBeforeUnmount, onMounted, ref, watch } from "vue";
import L from "leaflet";
import "leaflet/dist/leaflet.css";

const alamat = defineModel("alamat", { type: String, default: "" });
const lat = defineModel("lat", { type: Number, default: null });
const lng = defineModel("lng", { type: Number, default: null });

const props = defineProps({
    mapsKey: String,
    usaha: { type: Object, default: null },
    warna: { type: String, default: "#2563eb" },
    huruf: { type: String, default: "J" },
    label: { type: String, default: "Alamat" },
});

const elPeta = ref(null);
const cari = ref("");
const saran = ref([]);
const galat = ref(props.mapsKey ? "" : "API key Geoapify belum diisi di .env");

let peta, marker, jeda;
let urutan = 0;
let urutanCari = 0;

// Pakai fetch agar header aplikasi (axios) tidak ikut terkirim ke layanan luar.
async function geoapify(jalur, params) {
    const query = new URLSearchParams({ ...params, lang: "id", format: "json", apiKey: props.mapsKey });
    const respons = await fetch(`https://api.geoapify.com/v1/geocode/${jalur}?${query}`);
    if (!respons.ok) throw new Error("Geoapify gagal");

    return (await respons.json()).results ?? [];
}

function ikon(huruf, warna) {
    return L.divIcon({
        className: "",
        html: `<div style="width:30px;height:30px;border-radius:50%;background:${warna};color:#fff;border:2px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,.4);display:flex;align-items:center;justify-content:center;font-weight:700">${huruf}</div>`,
        iconSize: [30, 30],
        iconAnchor: [15, 15],
    });
}

function pasangMarker(posisi) {
    if (!marker) {
        marker = L.marker(posisi, { draggable: true, icon: ikon(props.huruf, props.warna), zIndexOffset: 100 }).addTo(peta);
        marker.on("dragend", () => pilihTitik(marker.getLatLng()));
    }
    marker.setLatLng(posisi);
}

function simpanTitik(a, b) {
    lat.value = Number(Number(a).toFixed(7));
    lng.value = Number(Number(b).toFixed(7));
    pasangMarker([lat.value, lng.value]);
}

// Klik peta atau geser penanda: cari alamat dari koordinat.
async function pilihTitik(posisi) {
    const nomor = ++urutan;
    const titik = posisi.wrap();
    galat.value = "";
    alamat.value = "";
    simpanTitik(titik.lat, titik.lng);

    try {
        const hasil = await geoapify("reverse", { lat: lat.value, lon: lng.value });
        if (nomor === urutan) alamat.value = hasil[0]?.formatted ?? "";
    } catch {
        if (nomor === urutan) galat.value = "Alamat tidak ditemukan otomatis. Tulis alamatnya secara manual.";
    }
}

function ketikCari() {
    clearTimeout(jeda);
    const nomor = ++urutanCari;
    if (cari.value.trim().length < 3) {
        saran.value = [];
        return;
    }

    jeda = setTimeout(async () => {
        try {
            const hasil = await geoapify("autocomplete", { text: cari.value, filter: "countrycode:id", limit: 5 });
            if (nomor === urutanCari) saran.value = hasil;
        } catch {
            if (nomor === urutanCari) galat.value = "Pencarian alamat gagal. Pilih titik langsung pada peta.";
        }
    }, 400);
}

function pilihSaran(item) {
    urutan++;
    urutanCari++;
    clearTimeout(jeda);
    galat.value = "";
    cari.value = "";
    saran.value = [];
    alamat.value = item.formatted;
    simpanTitik(item.lat, item.lon);
    peta.setView([item.lat, item.lon], 17);
}

onMounted(() => {
    const punyaTitik = lat.value !== null && lng.value !== null;
    const usaha = props.usaha ? [Number(props.usaha.latitude), Number(props.usaha.longitude)] : null;
    const pusat = punyaTitik ? [lat.value, lng.value] : (usaha ?? [-2.5, 118]);

    peta = L.map(elPeta.value).setView(pusat, punyaTitik || usaha ? 14 : 5);
    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap | <a href="https://www.geoapify.com/">Geoapify</a>',
    }).addTo(peta);
    peta.on("click", (e) => pilihTitik(e.latlng));

    if (usaha) {
        L.marker(usaha, { icon: ikon("L", "#0f172a"), title: "Lokasi laundry", interactive: false }).addTo(peta);
    }
    if (punyaTitik) pasangMarker(pusat);
});

onBeforeUnmount(() => {
    clearTimeout(jeda);
    peta?.remove();
});

watch([lat, lng], ([a, b]) => {
    if (peta && a !== null && b !== null) pasangMarker([a, b]);
});
</script>

<template>
    <div class="space-y-3">
        <div>
            <input
                v-model="cari"
                type="text"
                class="laundry-input"
                placeholder="Cari alamat atau nama tempat"
                autocomplete="off"
                @input="ketikCari"
                @keydown.enter.prevent
            />
            <ul v-if="saran.length" class="mt-1 divide-y divide-gray-100 rounded-xl border border-gray-200 bg-white">
                <li v-for="(item, i) in saran" :key="i">
                    <button type="button" class="w-full px-3 py-2 text-left text-sm hover:bg-blue-50" @click="pilihSaran(item)">
                        {{ item.formatted }}
                    </button>
                </li>
            </ul>
        </div>

        <div ref="elPeta" class="relative z-0 h-72 w-full overflow-hidden rounded-xl border border-gray-200"></div>
        <p class="text-xs text-gray-500">Cari alamat, klik peta, atau geser penanda.</p>
        <p v-if="galat" class="text-sm text-red-600">{{ galat }}</p>

        <label class="laundry-label">{{ label }}</label>
        <textarea
            v-model="alamat"
            rows="3"
            maxlength="2000"
            class="laundry-input"
            placeholder="Lengkapi dengan nomor rumah atau patokan"
        ></textarea>
    </div>
</template>
