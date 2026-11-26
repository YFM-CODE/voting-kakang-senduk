<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    nomor_peserta: '',
    nama: '',
    kategori: 'Kakang',
    foto: null,
    tempat_lahir: '',
    tanggal_lahir: '',
    asal_instansi: '',
    visi: '',
    misi: '',
    prestasi: '',
    deskripsi: '',
});

const submit = () => {
    form.post(route('admin.kontestan.store'));
};
</script>

<template>
    <Head title="Tambah Kontestan - Admin" />

    <AdminLayout>
        <div class="max-w-3xl mx-auto">
            <div class="mb-4">
                <Link :href="route('admin.kontestan.index')" class="text-sm font-semibold text-indigo-600 hover:underline">
                    &larr; Kembali ke Daftar Kontestan
                </Link>
            </div>

            <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-slate-200">
                <h1 class="text-xl font-bold text-slate-800 mb-6">Tambah Kontestan Baru</h1>

                <form @submit.prevent="submit" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Nomor Peserta *</label>
                            <input v-model="form.nomor_peserta" type="text" placeholder="Contoh: K-03" class="mt-1 w-full rounded-lg border-slate-300 text-sm" required />
                            <p v-if="form.errors.nomor_peserta" class="text-xs text-red-600 mt-1">{{ form.errors.nomor_peserta }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Kategori *</label>
                            <select v-model="form.kategori" class="mt-1 w-full rounded-lg border-slate-300 text-sm">
                                <option value="Kakang">Kakang</option>
                                <option value="Senduk">Senduk</option>
                            </select>
                            <p v-if="form.errors.kategori" class="text-xs text-red-600 mt-1">{{ form.errors.kategori }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Nama Lengkap *</label>
                        <input v-model="form.nama" type="text" class="mt-1 w-full rounded-lg border-slate-300 text-sm" required />
                        <p v-if="form.errors.nama" class="text-xs text-red-600 mt-1">{{ form.errors.nama }}</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Tempat Lahir</label>
                            <input v-model="form.tempat_lahir" type="text" class="mt-1 w-full rounded-lg border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Tanggal Lahir</label>
                            <input v-model="form.tanggal_lahir" type="date" class="mt-1 w-full rounded-lg border-slate-300 text-sm" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Asal Sekolah / Kampus / Instansi *</label>
                        <input v-model="form.asal_instansi" type="text" class="mt-1 w-full rounded-lg border-slate-300 text-sm" required />
                        <p v-if="form.errors.asal_instansi" class="text-xs text-red-600 mt-1">{{ form.errors.asal_instansi }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Foto Kontestan (JPG/PNG/WEBP, Maks 2MB) *</label>
                        <input @input="form.foto = $event.target.files[0]" type="file" accept="image/*" class="mt-1 w-full text-sm text-slate-600" required />
                        <p v-if="form.errors.foto" class="text-xs text-red-600 mt-1">{{ form.errors.foto }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Deskripsi Singkat *</label>
                        <textarea v-model="form.deskripsi" rows="2" class="mt-1 w-full rounded-lg border-slate-300 text-sm" required></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Visi *</label>
                        <textarea v-model="form.visi" rows="2" class="mt-1 w-full rounded-lg border-slate-300 text-sm" required></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Misi *</label>
                        <textarea v-model="form.misi" rows="3" class="mt-1 w-full rounded-lg border-slate-300 text-sm" required></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Prestasi / Pengalaman</label>
                        <textarea v-model="form.prestasi" rows="2" class="mt-1 w-full rounded-lg border-slate-300 text-sm"></textarea>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2.5 rounded-xl text-sm disabled:opacity-50"
                        >
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Kontestan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
