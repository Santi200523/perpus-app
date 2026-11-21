<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
    members: Object,
    filters: Object,
})

const search = ref(props.filters?.search || '')

watch(search, (value) => {
    router.get(route('members.index'), { search: value }, {
        preserveState: true,
        replace: true,
    })
})

function hapusMember(id) {
    if (confirm('Yakin ingin menghapus anggota ini?')) {
        router.delete(route('members.destroy', id))
    }
}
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

                    <div class="flex justify-between items-center mb-5">
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Cari nama, NIS/NIM, atau no HP..."
                            class="border-gray-300 rounded-md shadow-sm w-1/2"
                        />

                        <Link
                            :href="route('members.create')"
                            class="bg-blue-600 text-white px-4 py-2 rounded"
                        >
                            + Tambah Anggota
                        </Link>
                    </div>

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
                                <tr v-for="(member, index) in members.data" :key="member.id">
                                    <td class="border p-3">{{ members.from + index }}</td>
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

                                <tr v-if="members.data.length === 0">
                                    <td colspan="7" class="text-center p-5">
                                        Belum ada data anggota.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex gap-2 mt-5">
                        <Link
                            v-for="link in members.links"
                            :key="link.label"
                            :href="link.url || '#'"
                            v-html="link.label"
                            class="border px-3 py-2 rounded"
                            :class="{ 'bg-blue-600 text-white': link.active }"
                        />
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>