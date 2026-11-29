<script setup>
import { ref, watch, onBeforeUnmount } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import axios from 'axios';

const props = defineProps({ member: Object });

const form = useForm({
    nama: props.member.nama,
    nis_nim: props.member.nis_nim,
    no_hp: props.member.no_hp || '',
    alamat: props.member.alamat || '',
    foto: null,
});

const nisMessage = ref('');
const nisAvailable = ref(null);
const nisChecking = ref(false);
let timer = null;

watch(() => form.nis_nim, (value) => {
    clearTimeout(timer);
    nisMessage.value = '';
    nisAvailable.value = null;

    if (!value.trim()) {
        nisChecking.value = false;
        return;
    }

    nisChecking.value = true;

    timer = setTimeout(async () => {
        try {
            const response = await axios.get('/ajax/cek-nis-nim', {
                params: {
                    nis_nim: value,
                    member_id: props.member.id,
                }
            });

            nisAvailable.value = response.data.available;
            nisMessage.value = response.data.available
                ? 'NIS/NIM tersedia dan dapat digunakan.'
                : 'NIS/NIM sudah digunakan anggota lain.';
        } catch (error) {
            nisMessage.value = 'Gagal memeriksa NIS/NIM.';
            nisAvailable.value = null;
            console.error(error);
        } finally {
            nisChecking.value = false;
        }
    }, 500);
}, { immediate: true });

function submit() {
    if (!nisAvailable.value || nisChecking.value) {
        alert('Periksa NIS/NIM terlebih dahulu. Pastikan nomor tersedia.');
        return;
    }

    form.transform(data => ({
        ...data,
        _method: 'put',
    })).post(route('members.update', props.member.id), {
        forceFormData: true,
    });
}

onBeforeUnmount(() => clearTimeout(timer));
</script>

<template>
    <Head title="Edit Anggota" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">Edit Anggota</h2>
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

                            <p v-if="nisChecking" class="text-blue-600 text-sm mt-1">
                                Memeriksa NIS/NIM...
                            </p>
                            <p v-else-if="nisMessage" class="text-sm mt-1"
                                :class="nisAvailable ? 'text-green-600' : 'text-red-600'">
                                {{ nisMessage }}
                            </p>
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

                        <div v-if="member.foto" class="mb-4">
                            <label class="block mb-2">Foto Saat Ini</label>
                            <img :src="`/storage/${member.foto}`"
                                class="w-32 h-32 object-cover rounded" />
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2">Ganti Foto</label>
                            <input type="file"
                                accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                @change="form.foto = $event.target.files[0]" />
                            <div class="text-red-600 text-sm">{{ form.errors.foto }}</div>
                        </div>

                        <div class="flex gap-3">
                            <button type="submit"
                                :disabled="form.processing || nisAvailable !== true || nisChecking"
                                class="bg-blue-600 text-white px-4 py-2 rounded disabled:opacity-50">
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
