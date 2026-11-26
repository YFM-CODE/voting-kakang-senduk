<script setup>
import PemilihLayout from '@/Layouts/PemilihLayout.vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    kontestans: Array,
    periodeAktif: Object,
    filters: Object,
});

const page = usePage();
const user = computed(() => page.props.auth.user);

const search = ref(props.filters?.search || '');
const kategori = ref(props.filters?.kategori || '');

let searchTimeout = null;
watch([search, kategori], ([newSearch, newKategori]) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        router.get(
            route('pemilih.index'),
            { search: newSearch, kategori: newKategori },
            { preserveState: true, replace: true }
        );
    }, 300);
});

const kontestanDipilih = ref(null);
const voteForm = useForm({
    kontestan_id: null,
});

const bukaModalVote = (kontestan) => {
    kontestanDipilih.value = kontestan;
    voteForm.kontestan_id = kontestan.id;
};

const tutupModalVote = () => {
    kontestanDipilih.value = null;
    voteForm.reset();
};

const kirimSuara = () => {
    voteForm.post(route('pemilih.voting.store'), {
        preserveScroll: true,
        onSuccess: () => tutupModalVote(),
    });
};

const sudahVoteKategori = (kat) => {
    if (kat === 'Kakang') return user.value?.sudah_vote_kakang;
    if (kat === 'Senduk') return user.value?.sudah_vote_senduk;
    return false;
};

const apakahKontestanDipilih = (item) => {
    return (
        user.value?.voted_kontestan_ids?.includes(item.id) ||
        user.value?.vote_kakang_id === item.id ||
        user.value?.vote_senduk_id === item.id
    );
};

const formatTanggal = (tgl) => {
    if (!tgl) return '-';
    return new Date(tgl).toLocaleString('id-ID', {
        timeZone: 'Asia/Jakarta',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <Head title="Daftar Kontestan & Voting - Kakang Senduk" />

    <PemilihLayout>
        <div class="bg-gradient-to-r from-amber-600 to-yellow-600 rounded-2xl p-6 sm:p-8 text-white shadow-md mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <span class="inline-block bg-white/20 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full mb-2">
                        {{ periodeAktif ? 'Sesi Voting Sedang Berlangsung' : 'Sesi Voting Ditutup' }}
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-bold">
                        {{ periodeAktif ? periodeAktif.nama_periode : 'Pemilihan Duta Wisata Kakang & Senduk' }}
                    </h1>
                    <p v-if="periodeAktif" class="text-sm text-amber-100 mt-1">
                        Jadwal: {{ formatTanggal(periodeAktif.tanggal_mulai) }} s/d {{ formatTanggal(periodeAktif.tanggal_selesai) }} WIB
                    </p>
                    <p v-else class="text-sm text-amber-100 mt-1">
                        Saat ini belum ada periode voting aktif. Anda tetap dapat melihat profil seluruh kontestan.
                    </p>
                </div>

                <div class="bg-white/15 backdrop-blur-sm rounded-xl p-4 min-w-[240px]">
                    <p class="text-xs font-semibold uppercase tracking-wider text-amber-100 mb-2">Status Hak Suara Anda</p>
                    <div class="space-y-1.5 text-sm">
                        <div class="flex justify-between items-center">
                            <span>Kategori Kakang:</span>
                            <span class="font-bold px-2 py-0.5 rounded text-xs" :class="user.sudah_vote_kakang ? 'bg-emerald-500 text-white' : 'bg-white text-amber-800'">
                                {{ user.sudah_vote_kakang ? 'Sudah Memilih' : 'Belum Memilih' }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Kategori Senduk:</span>
                            <span class="font-bold px-2 py-0.5 rounded text-xs" :class="user.sudah_vote_senduk ? 'bg-emerald-500 text-white' : 'bg-white text-amber-800'">
                                {{ user.sudah_vote_senduk ? 'Sudah Memilih' : 'Belum Memilih' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 mb-6 flex flex-col sm:flex-row gap-4 justify-between items-center">
            <div class="flex space-x-2 w-full sm:w-auto">
                <button
                    @click="kategori = ''"
                    :class="kategori === '' ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    class="px-4 py-2 rounded-lg text-sm font-semibold transition flex-1 sm:flex-none"
                >
                    Semua
                </button>
                <button
                    @click="kategori = 'Kakang'"
                    :class="kategori === 'Kakang' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    class="px-4 py-2 rounded-lg text-sm font-semibold transition flex-1 sm:flex-none"
                >
                    Kakang
                </button>
                <button
                    @click="kategori = 'Senduk'"
                    :class="kategori === 'Senduk' ? 'bg-pink-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    class="px-4 py-2 rounded-lg text-sm font-semibold transition flex-1 sm:flex-none"
                >
                    Senduk
                </button>
            </div>

            <div class="w-full sm:w-80">
                <input
                    v-model="search"
                    type="text"
                    placeholder="Cari nama, nomor peserta, atau instansi..."
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500"
                />
            </div>
        </div>

        <!-- Daftar Kontestan -->
        <div v-if="kontestans.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div
                v-for="item in kontestans"
                :key="item.id"
                class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col justify-between hover:shadow-md transition"
            >
                <div>
                    <div class="relative h-64 bg-slate-100">
                        <img
                            :src="`/storage/${item.foto}`"
                            :alt="item.nama"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-full object-cover"
                            @error="$event.target.src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(item.nama) + '&background=f59e0b&color=fff&size=400'"
                        />
                        <span
                            class="absolute top-3 left-3 bg-slate-900/80 text-white text-xs font-bold px-3 py-1 rounded-full"
                        >
                            No. {{ item.nomor_peserta }}
                        </span>
                        <span
                            :class="item.kategori === 'Kakang' ? 'bg-blue-600' : 'bg-pink-600'"
                            class="absolute top-3 right-3 text-white text-xs font-bold px-3 py-1 rounded-full"
                        >
                            {{ item.kategori }}
                        </span>
                    </div>

                    <div class="p-5">
                        <h2 class="text-lg font-bold text-slate-800">{{ item.nama }}</h2>
                        <p class="text-xs font-medium text-slate-500 mt-0.5">{{ item.asal_instansi }}</p>
                        <p class="text-sm text-slate-600 mt-3 line-clamp-2">{{ item.deskripsi }}</p>
                    </div>
                </div>

                <div class="p-5 pt-0 flex items-center gap-2">
                    <Link
                        :href="route('pemilih.kontestan.show', item.id)"
                        class="flex-1 text-center py-2.5 px-4 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition"
                    >
                        Detail Profil
                    </Link>

                    <button
                        v-if="!periodeAktif"
                        disabled
                        class="flex-1 py-2.5 px-4 rounded-xl bg-slate-200 text-slate-500 text-xs font-semibold cursor-not-allowed"
                    >
                        Voting Ditutup
                    </button>
                    <button
                        v-else-if="apakahKontestanDipilih(item)"
                        disabled
                        class="flex-1 py-2.5 px-4 rounded-xl bg-emerald-600 text-white text-xs font-semibold cursor-not-allowed"
                    >
                        ✓ Pilihan Anda
                    </button>
                    <button
                        v-else-if="sudahVoteKategori(item.kategori)"
                        disabled
                        class="flex-1 py-2.5 px-4 rounded-xl bg-slate-100 text-slate-400 border border-slate-200 text-xs font-semibold cursor-not-allowed"
                    >
                        Hak Suara Terpakai
                    </button>
                    <button
                        v-else
                        @click="bukaModalVote(item)"
                        class="flex-1 py-2.5 px-4 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold shadow-sm transition"
                    >
                        Vote Sekarang
                    </button>
                </div>
            </div>
        </div>

        <div v-else class="bg-white rounded-2xl p-12 text-center border border-slate-200 text-slate-500">
            Tidak ada data kontestan yang sesuai dengan pencarian Anda.
        </div>

        <!-- Modal Konfirmasi Voting -->
        <div v-if="kontestanDipilih" class="fixed inset-0 bg-slate-900/60 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
                <h3 class="text-lg font-bold text-slate-800">Konfirmasi Pilihan</h3>
                <p class="text-sm text-slate-600 mt-2">
                    Apakah Anda yakin ingin memberikan suara kepada
                    <strong>{{ kontestanDipilih.nama }} ({{ kontestanDipilih.nomor_peserta }})</strong>
                    untuk kategori <strong>{{ kontestanDipilih.kategori }}</strong>? Pilihan yang sudah dikirim tidak dapat diubah.
                </p>
                <div class="mt-6 flex justify-end space-x-3">
                    <button
                        @click="tutupModalVote"
                        type="button"
                        class="px-4 py-2 text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition"
                    >
                        Batal
                    </button>
                    <button
                        @click="kirimSuara"
                        type="button"
                        :disabled="voteForm.processing"
                        class="px-5 py-2 text-sm font-semibold text-white bg-amber-600 hover:bg-amber-700 rounded-lg shadow transition"
                    >
                        {{ voteForm.processing ? 'Memproses...' : 'Ya, Kirim Suara' }}
                    </button>
                </div>
            </div>
        </div>
    </PemilihLayout>
</template>
