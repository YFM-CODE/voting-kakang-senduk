<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    statistik: Object,
    periodeAktif: Object,
    klasemenKakang: Array,
    klasemenSenduk: Array,
});
</script>

<template>
    <Head title="Panel Administrator - Kakang Senduk" />

    <AdminLayout>
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Ringkasan Pemilihan</h1>
                <p class="text-sm text-slate-500">
                    Status Sesi:
                    <span v-if="periodeAktif" class="font-semibold text-emerald-600">
                        Aktif ({{ periodeAktif.nama_periode }})
                    </span>
                    <span v-else class="font-semibold text-red-600">Tidak Ada Periode Aktif</span>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2 self-start">
                <a
                    :href="route('admin.laporan.excel')"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition"
                >
                    Export Excel
                </a>
                <a
                    :href="route('admin.laporan.pdf')"
                    class="bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition"
                >
                    Export PDF
                </a>
                <Link
                    :href="route('admin.kontestan.create')"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition"
                >
                    + Tambah Kontestan
                </Link>
            </div>
        </div>

        <!-- Kartu Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                <span class="text-xs font-bold uppercase text-slate-400">Total Kontestan</span>
                <p class="text-3xl font-extrabold text-slate-800 mt-1">{{ statistik.total_kontestan }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                <span class="text-xs font-bold uppercase text-slate-400">Pemilih Terdaftar</span>
                <p class="text-3xl font-extrabold text-indigo-600 mt-1">{{ statistik.total_pemilih }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                <span class="text-xs font-bold uppercase text-slate-400">Suara Kakang</span>
                <p class="text-3xl font-extrabold text-blue-600 mt-1">{{ statistik.total_suara_kakang }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                <span class="text-xs font-bold uppercase text-slate-400">Suara Senduk</span>
                <p class="text-3xl font-extrabold text-pink-600 mt-1">{{ statistik.total_suara_senduk }}</p>
            </div>
        </div>

        <!-- Klasemen Singkat Admin -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                <h2 class="font-bold text-lg text-slate-800 mb-4">Klasemen Kategori Kakang</h2>
                <div class="space-y-3">
                    <div
                        v-for="(item, idx) in klasemenKakang"
                        :key="item.id"
                        class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-200"
                    >
                        <div>
                            <span class="font-bold text-indigo-600 mr-2">#{{ idx + 1 }}</span>
                            <span class="font-semibold text-slate-800">{{ item.nama }}</span>
                            <span class="text-xs text-slate-500 ml-2">({{ item.nomor_peserta }})</span>
                        </div>
                        <span class="font-bold text-slate-900">{{ item.votings_count }} Suara</span>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                <h2 class="font-bold text-lg text-slate-800 mb-4">Klasemen Kategori Senduk</h2>
                <div class="space-y-3">
                    <div
                        v-for="(item, idx) in klasemenSenduk"
                        :key="item.id"
                        class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-200"
                    >
                        <div>
                            <span class="font-bold text-pink-600 mr-2">#{{ idx + 1 }}</span>
                            <span class="font-semibold text-slate-800">{{ item.nama }}</span>
                            <span class="text-xs text-slate-500 ml-2">({{ item.nomor_peserta }})</span>
                        </div>
                        <span class="font-bold text-slate-900">{{ item.votings_count }} Suara</span>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
