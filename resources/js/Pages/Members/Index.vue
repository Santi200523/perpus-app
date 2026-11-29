<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref, watch, onBeforeUnmount } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import axios from 'axios';

const props = defineProps({
    members: Object,
    filters: Object,
});

const page = usePage();
const search = ref(props.filters?.search || '');
const displayedMembers = ref(props.members.data || []);
const loading = ref(false);
const errorMessage = ref('');
let timer = null;

watch(search, (value) => {
    clearTimeout(timer);

    timer = setTimeout(async () => {
        loading.value = true;
        errorMessage.value = '';

        try {
            const response = await axios.get('/ajax/members', {
                params: { search: value }
            });

            displayedMembers.value = response.data;
        } catch (error) {
            errorMessage.value = 'Gagal mengambil data anggota.';
            console.error(error);
        } finally {
            loading.value = false;
        }
    }, 400);
});

function hapusMember(id) {
    if (confirm('Yakin ingin menghapus anggota ini?')) {
        router.delete(route('members.destroy', id));
    }
}

onBeforeUnmount(() => {
    clearTimeout(timer);
});
</script>

<template>
    <Head title="Data Anggota" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Data Anggota
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                    <div
                        v-if="page.props.flash?.success"
                        class="mb-4 rounded bg-green-100 p-3 text-green-800"
                    >
                        {{ page.props.flash.success }}
                    </div>

                    <div class="flex justify-between items-center mb-5 gap-3 flex-wrap">
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Cari nama, NIS/NIM, atau no HP..."
                            class="border-gray-300 rounded-md shadow-sm w-full md:w-1/2"
                        />

                        <Link
                            :href="route('members.create')"
                            class="bg-blue-600 text-white px-4 py-2 rounded"
                        >
                            + Tambah Anggota
                        </Link>
                    </div>

                    <p v-if="loading" class="mb-3 text-blue-600">
                        Sedang mencari anggota...
                    </p>

                    <p v-if="errorMessage" class="mb-3 text-red-600">
                        {{ errorMessage }}
                    </p>

                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse border">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border p-3">No</th>
                                    <th class="border p-3">Foto</th>
                                    <th class="border p-3">Nama</th>
                                    <th class="border p-3">NIS/NIM</th>
                                    <th class="border p-3">No HP</th>
                                    <th class="border p-3">Alamat</th>
                                    <th class="border p-3">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr
                                    v-for="(member, index) in displayedMembers"
                                    :key="member.id"
                                >
                                    <td class="border p-3">{{ index + 1 }}</td>

                                    <td class="border p-3">
                                        <img
                                            v-if="member.foto"
                                            :src="`/storage/${member.foto}`"
                                            class="w-14 h-14 object-cover rounded"
                                        />
                                        <span v-else>-</span>
                                    </td>

                                    <td class="border p-3">{{ member.nama }}</td>
                                    <td class="border p-3">{{ member.nis_nim }}</td>
                                    <td class="border p-3">{{ member.no_hp || '-' }}</td>
                                    <td class="border p-3">{{ member.alamat || '-' }}</td>

                                    <td class="border p-3 whitespace-nowrap">
                                        <Link
                                            :href="route('members.edit', member.id)"
                                            class="text-blue-600 mr-3"
                                        >
                                            Edit
                                        </Link>

                                        <button
                                            @click="hapusMember(member.id)"
                                            class="text-red-600"
                                        >
                                            Hapus
                                        </button>
                                    </td>
                                </tr>

                                <tr v-if="!loading && displayedMembers.length === 0">
                                    <td colspan="7" class="text-center p-5">
                                        Data anggota tidak ditemukan.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <p class="mt-3 text-sm text-gray-600">
                        Jumlah hasil: {{ displayedMembers.length }} anggota
                    </p>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
