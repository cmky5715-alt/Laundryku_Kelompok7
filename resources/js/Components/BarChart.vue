<script setup>
import { onMounted, onBeforeUnmount, ref, watch } from "vue";
import Chart from "chart.js/auto";

const props = defineProps({
    labels: {
        type: Array,
        default: () => [],
    },

    values: {
        type: Array,
        default: () => [],
    },

    title: {
        type: String,
        default: "Pendapatan Laundry",
    },
});

const canvas = ref(null);
let chart = null;

const formatRupiah = (angka) => {
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(angka || 0);
};

const createChart = () => {
    if (!canvas.value) return;

    if (chart) {
        chart.destroy();
        chart = null;
    }

    const total = props.values.reduce(
        (jumlah, nilai) => jumlah + Number(nilai || 0),
        0,
    );

    chart = new Chart(canvas.value, {
        type: "doughnut",

        data: {
            labels: [...props.labels],

            datasets: [
                {
                    label: props.title,
                    data: [...props.values],

                    backgroundColor: [
                        "#2563EB",
                        "#06B6D4",
                        "#10B981",
                        "#F59E0B",
                        "#8B5CF6",
                        "#EC4899",
                        "#64748B",
                        "#EF4444",
                        "#14B8A6",
                        "#F97316",
                        "#6366F1",
                        "#84CC16",
                    ],

                    borderColor: "#FFFFFF",
                    borderWidth: 3,
                    hoverOffset: 8,
                },
            ],
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: "60%",

            plugins: {
                legend: {
                    display: true,
                    position: "bottom",

                    labels: {
                        usePointStyle: true,
                        pointStyle: "circle",
                        padding: 18,
                        color: "#475569",

                        font: {
                            size: 12,
                        },
                    },
                },

                tooltip: {
                    callbacks: {
                        label: function (context) {
                            const label = context.label || "Lainnya";
                            const value = Number(context.parsed || 0);

                            const persentase =
                                total > 0
                                    ? ((value / total) * 100).toFixed(1)
                                    : 0;

                            return [
                                `${label}: ${formatRupiah(value)}`,
                                `Persentase: ${persentase}%`,
                            ];
                        },
                    },
                },
            },
        },
    });
};

onMounted(() => {
    createChart();
});

watch(
    () => [props.labels, props.values],
    () => createChart(),
    { deep: true },
);

onBeforeUnmount(() => {
    if (chart) {
        chart.destroy();
        chart = null;
    }
});
</script>

<template>
    <div class="relative h-80 w-full">
        <div
            v-if="!values.length || values.every((nilai) => Number(nilai) <= 0)"
            class="flex h-full flex-col items-center justify-center text-center"
        >
            <div
                class="mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-blue-50"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-7 w-7 text-blue-500"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"
                    />
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"
                    />
                </svg>
            </div>

            <p class="text-sm font-semibold text-gray-700">
                Belum Ada Data Pendapatan
            </p>

            <p class="mt-1 text-xs text-gray-400">
                Data grafik akan muncul setelah terdapat transaksi.
            </p>
        </div>

        <canvas v-else ref="canvas"></canvas>
    </div>
</template>
