<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';

defineProps({
    loans: Object,
});

const page = usePage();
</script>

<template>
    <AuthenticatedLayout>
        <div class="p-6">
            <h1 class="mb-4 text-xl font-bold">Data Peminjaman</h1>

            <div
                v-if="page.props.flash?.success"
                class="mb-4 rounded bg-green-100 p-3 text-green-800"
            >
                {{ page.props.flash.success }}
            </div>

            <div class="mb-4">
                <Link
                    href="/loans/create"
                    class="rounded bg-indigo-600 px-4 py-2 text-white"
                >
                    + Tambah Peminjaman
                </Link>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border p-2">No.</th>
                            <th class="border p-2">Anggota</th>
                            <th class="border p-2">Kode Buku</th>
                            <th class="border p-2">Buku</th>
                            <th class="border p-2">Tanggal Pinjam</th>
                            <th class="border p-2">Rencana Kembali</th>
                            <th class="border p-2">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="(loan, index) in loans.data" :key="loan.id">
                            <td class="border p-2">
                                {{ loans.from + index }}
                            </td>
                            <td class="border p-2">
                                {{ loan.member?.nama ?? '-' }}
                            </td>
                            <td class="border p-2">
                                {{ loan.book?.kode_buku ?? '-' }}
                            </td>
                            <td class="border p-2">
                                {{ loan.book?.judul ?? '-' }}
                            </td>
                            <td class="border p-2">
                                {{ loan.tanggal_pinjam }}
                            </td>
                            <td class="border p-2">
                                {{ loan.tanggal_kembali_rencana }}
                            </td>
                            <td class="border p-2">
                                <span
                                    :class="loan.status === 'dipinjam'
                                        ? 'rounded bg-yellow-100 px-2 py-1 text-yellow-800'
                                        : 'rounded bg-green-100 px-2 py-1 text-green-800'"
                                >
                                    {{ loan.status }}
                                </span>
                            </td>
                        </tr>

                        <tr v-if="loans.data.length === 0">
                            <td colspan="7" class="border p-4 text-center">
                                Belum ada data peminjaman.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                <Link
                    v-for="link in loans.links"
                    :key="link.label"
                    :href="link.url || '#'"
                    :class="[
                        'rounded border px-3 py-2',
                        link.active
                            ? 'bg-indigo-600 text-white'
                            : 'bg-white text-gray-700',
                        !link.url ? 'pointer-events-none opacity-50' : ''
                    ]"
                    v-html="link.label"
                />
            </div>
        </div>
    </AuthenticatedLayout>
</template>