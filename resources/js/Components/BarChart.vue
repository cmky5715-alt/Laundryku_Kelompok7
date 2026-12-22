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
        default: "Jumlah Pesanan",
    },
});

const canvas = ref(null);

let chart = null;

const createChart = () => {
    if (!canvas.value) return;

    if (chart) {
        chart.destroy();
    }

    chart = new Chart(canvas.value, {
        type: "bar",

        data: {
            labels: [...props.labels],

            datasets: [
                {
                    label: props.title,
                    data: [...props.values],
                    backgroundColor: "#3b82f6",
                    borderRadius: 7,
                    maxBarThickness: 45,
                },
            ],
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false,
                },
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        precision: 0,
                    },
                },

                x: {
                    grid: {
                        display: false,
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
    <div class="h-72 w-full">
        <canvas ref="canvas"></canvas>
    </div>
</template>
