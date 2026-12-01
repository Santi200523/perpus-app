<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BarChart from '@/Components/BarChart.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    jumlahBuku: { type: Number, default: 0 },
    jumlahAnggota: { type: Number, default: 0 },
    sedangDipinjam: { type: Number, default: 0 },
    peminjamanHariIni: { type: Number, default: 0 },
    totalDenda: { type: Number, default: 0 },
    grafikLabels: { type: Array, default: () => [] },
    grafikData: { type: Array, default: () => [] },
});

const menu = [
    {
        judul: 'Data Buku',
        deskripsi: 'Lihat dan kelola koleksi buku.',
        tautan: '/buku',
        ikon: '📚',
    },
    {
        judul: 'Data Anggota',
        deskripsi: 'Kelola data anggota perpustakaan.',
        tautan: '/members',
        ikon: '👥',
    },
    {
        judul: 'Peminjaman',
        deskripsi: 'Kelola peminjaman dan pengembalian buku.',
        tautan: '/loans',
        ikon: '📖',
    },
];
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dashboard Perpustakaan
            </h2>
        </template>

        <div class="min-h-screen bg-gray-100 py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <div class="mb-8 rounded-xl bg-blue-900 p-8 text-white shadow">
                    <p class="text-sm text-blue-200">
                        SISTEM INFORMASI PERPUSTAKAAN
                    </p>
                    <h1 class="mt-2 text-3xl font-bold">
                        Selamat Datang!
                    </h1>
                    <p class="mt-3 text-blue-100">
                        Pantau data buku, anggota, peminjaman, dan denda perpustakaan.
                    </p>
                </div>

                <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-5">

                    <div class="rounded-xl bg-white p-6 shadow-sm">
                        <p class="text-sm font-medium text-gray-500">Judul Buku</p>
                        <p class="mt-3 text-3xl font-bold text-blue-700">
                            {{ jumlahBuku }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-white p-6 shadow-sm">
                        <p class="text-sm font-medium text-gray-500">Anggota</p>
                        <p class="mt-3 text-3xl font-bold text-green-700">
                            {{ jumlahAnggota }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-white p-6 shadow-sm">
                        <p class="text-sm font-medium text-gray-500">Sedang Dipinjam</p>
                        <p class="mt-3 text-3xl font-bold text-orange-600">
                            {{ sedangDipinjam }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-white p-6 shadow-sm">
                        <p class="text-sm font-medium text-gray-500">Total Denda</p>
                        <p class="mt-3 text-3xl font-bold text-red-600">
                            Rp {{ Number(totalDenda).toLocaleString('id-ID') }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-white p-6 shadow-sm">
                        <p class="text-sm font-medium text-gray-500">Peminjaman Hari Ini</p>
                        <p class="mt-3 text-3xl font-bold text-purple-700">
                            {{ peminjamanHariIni }}
                        </p>
                    </div>

                </div>

                <div class="mb-8 rounded-xl bg-white p-6 shadow-sm">
                    <h3 class="mb-6 text-lg font-bold text-gray-800">
                        Grafik Peminjaman 12 Bulan Terakhir
                    </h3>

                    <BarChart
                        :labels="grafikLabels"
                        :data="grafikData"
                    />
                </div>

                <h3 class="mb-4 text-lg font-bold text-gray-800">
                    Menu Perpustakaan
                </h3>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <Link
                        v-for="item in menu"
                        :key="item.judul"
                        :href="item.tautan"
                        class="rounded-xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md"
                    >
                        <div class="text-4xl">{{ item.ikon }}</div>

                        <h4 class="mt-4 text-lg font-bold text-gray-800">
                            {{ item.judul }}
                        </h4>

                        <p class="mt-2 text-sm text-gray-600">
                            {{ item.deskripsi }}
                        </p>

                        <p class="mt-5 font-semibold text-blue-700">
                            Buka menu →
                        </p>
                    </Link>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>