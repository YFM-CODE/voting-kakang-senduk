<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';

defineProps({
    periodes: Array,
});

const form = useForm({
    nama_periode: '',
    tanggal_mulai: '',
    tanggal_selesai: '',
    status: 'Aktif',
});

const tambahPeriode = () => {
    form.post(route('admin.periode.store'), {
        onSuccess: () => form.reset(),
    });
};

const ubahStatus = (id) => {
    router.patch(route('admin.periode.toggle', id));
};

const formatTanggal = (tgl) => {
    if (!tgl) return '-';
    return new Date(tgl).toLocaleString('id-ID', {
        timeZone: 'Asia/Jakarta',
        day: '2-digit',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    }) + ' WIB';
};
</script>

<template>
    <Head title="Kelola Periode Voting - Admin" />

    <AdminLayout>
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Pengaturan Periode Voting</h1>

        <!-- Form Tambah Periode -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 mb-6">
            <h2 class="font-bold text-base text-slate-800 mb-4">Buat Periode Voting Baru</h2>
            <form @submit.prevent="tambahPeriode" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="block text-xs font-semibold text-slate-600">Nama Periode</label>
                    <input v-model="form.nama_periode" type="text" placeholder="Grand Final 2026" class="mt-1 w-full rounded-lg border-slate-300 text-sm" required />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600">Waktu Mulai</label>
                    <input v-model="form.tanggal_mulai" type="datetime-local" class="mt-1 w-full rounded-lg border-slate-300 text-sm" required />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600">Waktu Selesai</label>
                    <input v-model="form.tanggal_selesai" type="datetime-local" class="mt-1 w-full rounded-lg border-slate-300 text-sm" required />
                </div>
                <div>
                    <button type="submit" :disabled="form.processing" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg text-sm">
                        Simpan & Aktifkan
                    </button>
                </div>
            </form>
        </div>

        <!-- Daftar Periode -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase text-slate-500">
                        <th class="p-4">Nama Periode</th>
                        <th class="p-4">Mulai</th>
                        <th class="p-4">Selesai</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr v-for="p in periodes" :key="p.id">
                        <td class="p-4 font-bold text-slate-800">{{ p.nama_periode }}</td>
                        <td class="p-4 text-slate-600">{{ formatTanggal(p.tanggal_mulai) }}</td>
                        <td class="p-4 text-slate-600">{{ formatTanggal(p.tanggal_selesai) }}</td>
                        <td class="p-4">
                            <span
                                :class="p.status === 'Aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600'"
                                class="px-3 py-1 rounded-full text-xs font-bold"
                            >
                                {{ p.status }}
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            <button
                                @click="ubahStatus(p.id)"
                                :class="p.status === 'Aktif' ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-emerald-600 text-white hover:bg-emerald-700'"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                            >
                                {{ p.status === 'Aktif' ? 'Tutup Voting' : 'Buka / Aktifkan' }}
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>
