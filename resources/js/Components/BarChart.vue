<script setup>
import { ref, onMounted, onBeforeUnmount, watch } from 'vue';
import { Chart, BarController, BarElement, CategoryScale, LinearScale, Tooltip, Legend } from 'chart.js';

Chart.register(
    BarController,
    BarElement,
    CategoryScale,
    LinearScale,
    Tooltip,
    Legend
);

const props = defineProps({
    labels: {
        type: Array,
        default: () => [],
    },
    data: {
        type: Array,
        default: () => [],
    },
});

const canvas = ref(null);
let chart = null;

function buatGrafik() {
    if (chart) {
        chart.destroy();
    }

    if (!canvas.value) return;

    chart = new Chart(canvas.value, {
        type: 'bar',
        data: {
            labels: props.labels,
            datasets: [{
                label: 'Jumlah Peminjaman',
                data: props.data,
                backgroundColor: '#2563eb',
                borderRadius: 6,
                maxBarThickness: 48,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                    },
                },
            },
        },
    });
}

onMounted(buatGrafik);

watch(
    () => [props.labels, props.data],
    buatGrafik,
    { deep: true }
);

onBeforeUnmount(() => {
    if (chart) {
        chart.destroy();
    }
});
</script>

<template>
    <div class="relative h-80 w-full">
        <canvas ref="canvas"></canvas>
    </div>
</template>