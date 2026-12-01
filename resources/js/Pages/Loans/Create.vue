<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    members: Array,
    books: Array,
});

const form = useForm({
    member_id: '',
    book_id: '',
});

function submit() {
    form.post(route('loans.store'));
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="p-6">
            <h1 class="mb-4 text-xl font-bold">Tambah Peminjaman</h1>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="mb-1 block">Pilih Anggota</label>
                    <select v-model="form.member_id" class="w-full rounded border p-2">
                        <option value="">-- Pilih Anggota --</option>
                        <option v-for="member in members" :key="member.id" :value="member.id">
                            {{ member.nama }} - {{ member.nis_nim }}
                        </option>
                    </select>
                    <span class="text-red-600">{{ form.errors.member_id }}</span>
                </div>

                <div>
                    <label class="mb-1 block">Pilih Buku</label>
                    <select v-model="form.book_id" class="w-full rounded border p-2">
                        <option value="">-- Pilih Buku --</option>
                        <option v-for="book in books" :key="book.id" :value="book.id">
                            {{ book.kode_buku }} - {{ book.judul }} (Stok: {{ book.stok }})
                        </option>
                    </select>
                    <span class="text-red-600">{{ form.errors.book_id }}</span>
                </div>

                <div class="rounded border border-blue-200 bg-blue-50 p-3 text-blue-800">
                    Masa peminjaman adalah 14 hari. Tanggal dibuat otomatis oleh sistem.
                </div>

                <div class="flex gap-2">
                    <button type="submit" :disabled="form.processing"
                        class="rounded bg-indigo-600 px-4 py-2 text-white">
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Peminjaman' }}
                    </button>
                    <Link href="/loans" class="rounded border px-4 py-2">Kembali</Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>