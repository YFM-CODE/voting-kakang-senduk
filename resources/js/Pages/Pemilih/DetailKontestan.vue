<script setup>
import PemilihLayout from '@/Layouts/PemilihLayout.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    kontestan: Object,
    periodeAktif: Object,
});

const page = usePage();
const user = computed(() => page.props.auth.user);

const sudahVote = computed(() => {
    if (props.kontestan.kategori === 'Kakang') return user.value?.sudah_vote_kakang;
    if (props.kontestan.kategori === 'Senduk') return user.value?.sudah_vote_senduk;
    return false;
});

const apakahKontestanIniDipilih = computed(() => {
    return (
        user.value?.voted_kontestan_ids?.includes(props.kontestan.id) ||
        user.value?.vote_kakang_id === props.kontestan.id ||
        user.value?.vote_senduk_id === props.kontestan.id
    );
});

const showModal = ref(false);
const voteForm = useForm({
    kontestan_id: props.kontestan.id,
});

const kirimSuara = () => {
    voteForm.post(route('pemilih.voting.store'), {
        onSuccess: () => (showModal.value = false),
    });
};

const formatTanggalLahir = (tgl) => {
    if (!tgl) return '-';
    return new Date(tgl).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
};
</script>

<template>
    <Head :title="`Profil ${kontestan.nama}`" />

    <PemilihLayout>
        <div class="mb-4">
            <Link :href="route('pemilih.index')" class="text-sm font-semibold text-amber-700 hover:underline">
                &larr; Kembali ke Daftar Kontestan
            </Link>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-3">
                <!-- Foto Ukuran Besar -->
                <div class="bg-slate-100 h-96 md:h-auto">
                    <img
                        :src="`/storage/${kontestan.foto}`"
                        :alt="kontestan.nama"
                        decoding="async"
                        class="w-full h-full object-cover"
                        @error="$event.target.src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(kontestan.nama) + '&background=f59e0b&color=fff&size=500'"
                    />
                </div>

                <!-- Informasi Lengkap Kontestan -->
                <div class="p-6 sm:p-8 md:col-span-2 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="bg-slate-800 text-white text-xs font-bold px-3 py-1 rounded-full">
                                Nomor Peserta: {{ kontestan.nomor_peserta }}
                            </span>
                            <span
                                :class="kontestan.kategori === 'Kakang' ? 'bg-blue-600' : 'bg-pink-600'"
                                class="text-white text-xs font-bold px-3 py-1 rounded-full"
                            >
                                Kategori {{ kontestan.kategori }}
                            </span>
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ kontestan.nama }}</h1>
                        <p class="text-sm text-slate-500 mt-1">{{ kontestan.asal_instansi }}</p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5 p-4 bg-slate-50 rounded-xl border border-slate-100 text-sm">
                            <div>
                                <span class="text-slate-400 block text-xs">Tempat, Tanggal Lahir</span>
                                <span class="font-semibold text-slate-800">
                                    {{ kontestan.tempat_lahir || '-' }}, {{ formatTanggalLahir(kontestan.tanggal_lahir) }}
                                </span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-xs">Asal Sekolah / Perguruan Tinggi / Instansi</span>
                                <span class="font-semibold text-slate-800">{{ kontestan.asal_instansi }}</span>
                            </div>
                        </div>

                        <div class="mt-6 space-y-4">
                            <div>
                                <h3 class="text-sm font-bold uppercase tracking-wider text-amber-700">Deskripsi Singkat</h3>
                                <p class="text-slate-700 text-sm mt-1 leading-relaxed">{{ kontestan.deskripsi }}</p>
                            </div>

                            <div>
                                <h3 class="text-sm font-bold uppercase tracking-wider text-amber-700">Visi</h3>
                                <p class="text-slate-700 text-sm mt-1 leading-relaxed">{{ kontestan.visi }}</p>
                            </div>

                            <div>
                                <h3 class="text-sm font-bold uppercase tracking-wider text-amber-700">Misi</h3>
                                <p class="text-slate-700 text-sm mt-1 whitespace-pre-line leading-relaxed">{{ kontestan.misi }}</p>
                            </div>

                            <div v-if="kontestan.prestasi">
                                <h3 class="text-sm font-bold uppercase tracking-wider text-amber-700">Prestasi / Pengalaman</h3>
                                <p class="text-slate-700 text-sm mt-1 whitespace-pre-line leading-relaxed">{{ kontestan.prestasi }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Vote di Halaman Detail -->
                    <div class="mt-8 pt-6 border-t border-slate-200 flex items-center justify-between">
                        <span class="text-xs text-slate-500">
                            Setiap pemilih berhak 1 suara untuk kategori {{ kontestan.kategori }}.
                        </span>

                        <button
                            v-if="!periodeAktif"
                            disabled
                            class="px-6 py-2.5 bg-slate-200 text-slate-500 font-semibold text-sm rounded-xl cursor-not-allowed"
                        >
                            Voting Ditutup
                        </button>
                        <button
                            v-else-if="apakahKontestanIniDipilih"
                            disabled
                            class="px-6 py-2.5 bg-emerald-600 text-white font-semibold text-sm rounded-xl cursor-not-allowed"
                        >
                            ✓ Pilihan Anda (Kategori {{ kontestan.kategori }})
                        </button>
                        <button
                            v-else-if="sudahVote"
                            disabled
                            class="px-6 py-2.5 bg-slate-100 text-slate-400 border border-slate-200 font-semibold text-sm rounded-xl cursor-not-allowed"
                        >
                            Hak Suara Kategori {{ kontestan.kategori }} Sudah Terpakai
                        </button>
                        <button
                            v-else
                            @click="showModal = true"
                            class="px-8 py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-semibold text-sm rounded-xl shadow transition"
                        >
                            Vote {{ kontestan.nama }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Konfirmasi -->
        <div v-if="showModal" class="fixed inset-0 bg-slate-900/60 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
                <h3 class="text-lg font-bold text-slate-800">Konfirmasi Pilihan</h3>
                <p class="text-sm text-slate-600 mt-2">
                    Anda akan memilih <strong>{{ kontestan.nama }} ({{ kontestan.nomor_peserta }})</strong> untuk kategori <strong>{{ kontestan.kategori }}</strong>. Lanjutkan?
                </p>
                <div class="mt-6 flex justify-end space-x-3">
                    <button @click="showModal = false" class="px-4 py-2 text-sm font-semibold bg-slate-100 rounded-lg">
                        Batal
                    </button>
                    <button @click="kirimSuara" :disabled="voteForm.processing" class="px-5 py-2 text-sm font-semibold text-white bg-amber-600 rounded-lg">
                        Ya, Konfirmasi Vote
                    </button>
                </div>
            </div>
        </div>
    </PemilihLayout>
</template>
