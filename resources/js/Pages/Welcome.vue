<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    canLogin: {
        type: Boolean,
        default: true,
    },
    canRegister: {
        type: Boolean,
        default: true,
    },
    periodeAktif: {
        type: Object,
        default: null,
    },
});

const page = usePage();
const user = computed(() => page.props.auth?.user);

const dashboardRoute = computed(() => {
    if (!user.value) return route('login');
    return user.value.is_admin ? route('admin.index') : route('pemilih.index');
});

const formatTanggal = (tgl) => {
    if (!tgl) return '-';
    return new Date(tgl).toLocaleString('id-ID', {
        timeZone: 'Asia/Jakarta',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    }) + ' WIB';
};
</script>

<template>
    <Head title="Beranda - E-Voting Kakang & Senduk" />

    <div class="min-h-screen bg-slate-50 flex flex-col justify-between text-slate-800">
        <!-- Navbar -->
        <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <span class="w-9 h-9 rounded-xl bg-amber-600 text-white font-bold flex items-center justify-center shadow-sm">
                        KS
                    </span>
                    <div>
                        <span class="font-bold text-lg text-slate-900 block leading-none">Kakang &amp; Senduk</span>
                        <span class="text-xs text-slate-500">Sistem E-Voting Duta Wisata</span>
                    </div>
                </div>

                <nav v-if="canLogin" class="flex items-center space-x-3">
                    <Link
                        v-if="user"
                        :href="dashboardRoute"
                        class="bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow-sm transition"
                    >
                        {{ user.is_admin ? 'Dashboard Admin' : 'Halaman Voting' }} &rarr;
                    </Link>

                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="text-slate-700 hover:text-amber-700 hover:bg-slate-100 text-sm font-semibold px-4 py-2 rounded-xl transition"
                        >
                            Masuk
                        </Link>
                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow-sm transition"
                        >
                            Daftar Pemilih
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <!-- Hero Section -->
        <main class="flex-1">
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-20">
                <div class="bg-gradient-to-br from-amber-600 via-amber-500 to-yellow-600 rounded-3xl p-8 sm:p-12 lg:p-16 text-white shadow-xl relative overflow-hidden">
                    <div class="max-w-3xl relative z-10">
                        <span class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm text-xs font-bold uppercase tracking-wider px-3.5 py-1.5 rounded-full mb-4">
                            <span
                                class="w-2 h-2 rounded-full"
                                :class="periodeAktif ? 'bg-emerald-300 animate-pulse' : 'bg-amber-200'"
                            ></span>
                            {{ periodeAktif ? `Voting Aktif: ${periodeAktif.nama_periode}` : 'Portal Resmi Pemilihan Duta Wisata' }}
                        </span>

                        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                            Dukung Finalis Terbaik Kakang &amp; Senduk Pilihan Anda
                        </h1>

                        <p class="mt-4 text-base sm:text-lg text-amber-50 leading-relaxed">
                            Berikan hak suara Anda secara langsung, transparan, dan akurat untuk memilih Duta Wisata Kakang &amp; Senduk favorit. Setiap pemilih memiliki 1 hak suara untuk kategori Kakang dan 1 hak suara untuk kategori Senduk.
                        </p>

                        <p v-if="periodeAktif" class="mt-3 text-xs sm:text-sm text-amber-100 font-medium">
                            Jadwal Voting: {{ formatTanggal(periodeAktif.tanggal_mulai) }} s/d {{ formatTanggal(periodeAktif.tanggal_selesai) }}
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-4">
                            <Link
                                v-if="user"
                                :href="dashboardRoute"
                                class="bg-white text-amber-800 hover:bg-amber-50 font-bold text-sm sm:text-base px-6 py-3.5 rounded-xl shadow-md transition"
                            >
                                Buka Halaman Voting Sekarang
                            </Link>

                            <template v-else>
                                <Link
                                    :href="route('login')"
                                    class="bg-white text-amber-800 hover:bg-amber-50 font-bold text-sm sm:text-base px-6 py-3.5 rounded-xl shadow-md transition"
                                >
                                    Masuk untuk Memilih
                                </Link>
                                <Link
                                    v-if="canRegister"
                                    :href="route('register')"
                                    class="bg-amber-800/40 hover:bg-amber-800/60 border border-white/30 text-white font-semibold text-sm sm:text-base px-6 py-3.5 rounded-xl transition"
                                >
                                    Daftar Akun Baru
                                </Link>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Langkah Voting -->
                <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 font-extrabold flex items-center justify-center text-sm mb-4">
                            1
                        </div>
                        <h2 class="text-base font-bold text-slate-900">Registrasi &amp; Login Akun</h2>
                        <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                            Daftarkan diri Anda menggunakan nama lengkap, email aktif, dan nomor HP, lalu masuk ke sistem e-voting.
                        </p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 font-extrabold flex items-center justify-center text-sm mb-4">
                            2
                        </div>
                        <h2 class="text-base font-bold text-slate-900">Kenali &amp; Pilih Kontestan</h2>
                        <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                            Lihat profil, visi, misi, serta prestasi masing-masing finalis, kemudian berikan 1 suara untuk Kakang dan 1 suara untuk Senduk.
                        </p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-pink-100 text-pink-700 font-extrabold flex items-center justify-center text-sm mb-4">
                            3
                        </div>
                        <h2 class="text-base font-bold text-slate-900">Pantau Klasemen Real-Time</h2>
                        <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                            Perolehan suara dihitung secara otomatis dan dapat dipantau secara langsung melalui halaman Klasemen Sementara.
                        </p>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-200 py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-2">
                <span>&copy; {{ new Date().getFullYear() }} Pemilihan Duta Wisata Kakang &amp; Senduk.</span>
                <span>Sistem E-Voting Resmi</span>
            </div>
        </footer>
    </div>
</template>
