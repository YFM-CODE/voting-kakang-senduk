<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    kontestans: Array,
    filters: Object,
});

const hapusKontestan = (item) => {
    if (confirm(`Yakin ingin menghapus kontestan ${item.nama}?`)) {
        router.delete(route('admin.kontestan.destroy', item.id));
    }
};
</script>

<template>
    <Head title="Kelola Kontestan - Admin" />

    <AdminLayout>
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Kelola Data Kontestan</h1>
            <Link
                :href="route('admin.kontestan.create')"
                class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition"
            >
                + Tambah Kontestan
            </Link>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase text-slate-500">
                        <th class="p-4">Foto</th>
                        <th class="p-4">No. Peserta</th>
                        <th class="p-4">Nama Lengkap</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Asal Instansi</th>
                        <th class="p-4">Suara</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <tr v-for="item in kontestans" :key="item.id" class="hover:bg-slate-50">
                        <td class="p-4">
                            <img
                                :src="`/storage/${item.foto}`"
                                :alt="item.nama"
                                loading="lazy"
                                decoding="async"
                                class="w-12 h-12 rounded-lg object-cover bg-slate-200"
                                @error="$event.target.src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(item.nama) + '&background=f59e0b&color=fff'"
                            />
                        </td>
                        <td class="p-4 font-bold text-slate-700">{{ item.nomor_peserta }}</td>
                        <td class="p-4 font-semibold text-slate-900">{{ item.nama }}</td>
                        <td class="p-4">
                            <span
                                :class="item.kategori === 'Kakang' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700'"
                                class="px-2.5 py-1 rounded-full text-xs font-bold"
                            >
                                {{ item.kategori }}
                            </span>
                        </td>
                        <td class="p-4 text-slate-600">{{ item.asal_instansi }}</td>
                        <td class="p-4 font-bold text-slate-800">{{ item.votings_count }}</td>
                        <td class="p-4 text-right space-x-2">
                            <Link
                                :href="route('admin.kontestan.edit', item.id)"
                                class="inline-block bg-amber-100 hover:bg-amber-200 text-amber-800 px-3 py-1.5 rounded-lg text-xs font-semibold"
                            >
                                Edit
                            </Link>
                            <button
                                @click="hapusKontestan(item)"
                                class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-1.5 rounded-lg text-xs font-semibold"
                            >
                                Hapus
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>
