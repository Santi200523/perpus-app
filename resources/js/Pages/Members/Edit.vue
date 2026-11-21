<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
    member: Object,
})

const form = useForm({
    nama: props.member.nama,
    nis_nim: props.member.nis_nim,
    no_hp: props.member.no_hp || '',
    alamat: props.member.alamat || '',
    foto: null,
})

function submit() {
    form.transform(data => ({
        ...data,
        _method: 'put',
    })).post(route('members.update', props.member.id), {
        forceFormData: true,
    })
}
</script>

<template>
    <Head title="Edit Anggota" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">
                Edit Anggota
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                    <form @submit.prevent="submit" enctype="multipart/form-data">

                        <div class="mb-4">
                            <label class="block mb-2">Nama Anggota *</label>
                            <input v-model="form.nama" type="text"
                                class="w-full border-gray-300 rounded-md" />
                            <div class="text-red-600 text-sm">{{ form.errors.nama }}</div>
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2">NIS/NIM *</label>
                            <input v-model="form.nis_nim" type="text"
                                class="w-full border-gray-300 rounded-md" />
                            <div class="text-red-600 text-sm">{{ form.errors.nis_nim }}</div>
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2">Nomor HP</label>
                            <input v-model="form.no_hp" type="text"
                                class="w-full border-gray-300 rounded-md" />
                            <div class="text-red-600 text-sm">{{ form.errors.no_hp }}</div>
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2">Alamat</label>
                            <textarea v-model="form.alamat"
                                class="w-full border-gray-300 rounded-md"></textarea>
                            <div class="text-red-600 text-sm">{{ form.errors.alamat }}</div>
                        </div>

                        <div class="mb-4" v-if="member.foto">
                            <label class="block mb-2">Foto Saat Ini</label>
                            <img :src="`/storage/${member.foto}`"
                                class="w-32 h-32 object-cover rounded" />
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2">Ganti Foto (JPG/PNG, maksimal 2 MB)</label>
                            <input type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                @change="form.foto = $event.target.files[0]" />
                            <div class="text-red-600 text-sm">{{ form.errors.foto }}</div>
                        </div>

                        <div class="flex gap-3">
                            <button type="submit" :disabled="form.processing"
                                class="bg-blue-600 text-white px-4 py-2 rounded">
                                Update
                            </button>

                            <Link :href="route('members.index')"
                                class="bg-gray-500 text-white px-4 py-2 rounded">
                                Kembali
                            </Link>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>