<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    pemilihs: [Object, Array],
});

const daftarPemilih = computed(() => {
    return Array.isArray(props.pemilihs) ? props.pemilihs : (props.pemilihs?.data || []);
});

const paginationLinks = computed(() => {
    return !Array.isArray(props.pemilihs) && props.pemilihs?.links ? props.pemilihs.links : [];
});

const hapusPemilih = (user) => {
    if (confirm(`Yakin ingin menghapus akun pemilih ${user.name}?`)) {
        router.delete(route('admin.pemilih.destroy', user.id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Data Pemilih - Admin" />

    <AdminLayout>
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Daftar Akun Pemilih</h1>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase text-slate-500">
                        <th class="p-4">Nama Lengkap</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Nomor HP</th>
                        <th class="p-4">Status Voting</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr v-for="u in daftarPemilih" :key="u.id">
                        <td class="p-4 font-bold text-slate-800">{{ u.name }}</td>
                        <td class="p-4 text-slate-600">{{ u.email }}</td>
                        <td class="p-4 text-slate-600">{{ u.no_hp }}</td>
                        <td class="p-4">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700">
                                {{ u.votings_count ?? u.votings?.length ?? 0 }} / 2 Kategori Terpakai
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            <button
                                @click="hapusPemilih(u)"
                                class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-1.5 rounded-lg text-xs font-semibold"
                            >
                                Hapus Akun
                            </button>
                        </td>
                    </tr>
                    <tr v-if="daftarPemilih.length === 0">
                        <td colspan="5" class="p-8 text-center text-slate-500">
                            Belum ada akun pemilih terdaftar.
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Paginasi -->
            <div v-if="paginationLinks.length > 3" class="p-4 border-t border-slate-100 flex flex-wrap items-center justify-end gap-1">
                <template v-for="(link, idx) in paginationLinks" :key="idx">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        preserve-scroll
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition"
                        :class="link.active ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                        v-html="link.label"
                    />
                    <span
                        v-else
                        class="px-3 py-1.5 rounded-lg text-xs text-slate-400 border border-slate-100"
                        v-html="link.label"
                    />
                </template>
            </div>
        </div>
    </AdminLayout>
</template>
