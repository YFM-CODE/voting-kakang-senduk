<script setup>
import PemilihLayout from '@/Layouts/PemilihLayout.vue';
import { Head, router } from '@inertiajs/vue3';

const props = defineProps({
    klasemenKakang: Array,
    klasemenSenduk: Array,
    totalSuaraKakang: Number,
    totalSuaraSenduk: Number,
    waktuPembaruan: String,
});

const hitungPersen = (suara, total) => {
    if (!total || total === 0) return 0;
    return ((suara / total) * 100).toFixed(1);
};

const refreshKlasemen = () => {
    router.reload({ only: ['klasemenKakang', 'klasemenSenduk', 'totalSuaraKakang', 'totalSuaraSenduk', 'waktuPembaruan'] });
};
</script>

<template>
    <Head title="Klasemen Sementara - Kakang Senduk" />

    <PemilihLayout>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Klasemen Perolehan Suara</h1>
                <p class="text-sm text-slate-500">Pembaruan terakhir: {{ waktuPembaruan }} WIB</p>
            </div>
            <button
                @click="refreshKlasemen"
                class="bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2 rounded-xl shadow-sm transition self-start"
            >
                Segarkan Data
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Klasemen Kakang -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                    <div>
                        <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full uppercase">Kategori Kakang</span>
                        <h2 class="text-lg font-bold text-slate-800 mt-1">Peringkat Sementara Kakang</h2>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-400 block">Total Suara Masuk</span>
                        <span class="text-xl font-bold text-blue-600">{{ totalSuaraKakang }}</span>
                    </div>
                </div>

                <div class="space-y-4">
                    <div
                        v-for="(item, index) in klasemenKakang"
                        :key="item.id"
                        class="p-4 rounded-xl border"
                        :class="index === 0 ? 'bg-amber-50/60 border-amber-300' : 'bg-slate-50 border-slate-200'"
                    >
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center space-x-3">
                                <span
                                    class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm"
                                    :class="index === 0 ? 'bg-amber-500 text-white' : index === 1 ? 'bg-slate-400 text-white' : index === 2 ? 'bg-amber-700 text-white' : 'bg-slate-200 text-slate-700'"
                                >
                                    #{{ index + 1 }}
                                </span>
                                <div>
                                    <p class="font-bold text-slate-800 text-sm">{{ item.nama }}</p>
                                    <p class="text-xs text-slate-500">{{ item.nomor_peserta }} • {{ item.asal_instansi }}</p>
                                </div>
                            </div>

                            <div class="text-right">
                                <span class="font-bold text-slate-900 text-sm">{{ item.votings_count }} Suara</span>
                                <span class="text-xs text-slate-500 block">{{ hitungPersen(item.votings_count, totalSuaraKakang) }}%</span>
                            </div>
                        </div>

                        <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                            <div
                                class="bg-blue-600 h-2 rounded-full transition-all duration-500"
                                :style="{ width: hitungPersen(item.votings_count, totalSuaraKakang) + '%' }"
                            ></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Klasemen Senduk -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                    <div>
                        <span class="bg-pink-100 text-pink-700 text-xs font-bold px-2.5 py-1 rounded-full uppercase">Kategori Senduk</span>
                        <h2 class="text-lg font-bold text-slate-800 mt-1">Peringkat Sementara Senduk</h2>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-400 block">Total Suara Masuk</span>
                        <span class="text-xl font-bold text-pink-600">{{ totalSuaraSenduk }}</span>
                    </div>
                </div>

                <div class="space-y-4">
                    <div
                        v-for="(item, index) in klasemenSenduk"
                        :key="item.id"
                        class="p-4 rounded-xl border"
                        :class="index === 0 ? 'bg-amber-50/60 border-amber-300' : 'bg-slate-50 border-slate-200'"
                    >
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center space-x-3">
                                <span
                                    class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm"
                                    :class="index === 0 ? 'bg-amber-500 text-white' : index === 1 ? 'bg-slate-400 text-white' : index === 2 ? 'bg-amber-700 text-white' : 'bg-slate-200 text-slate-700'"
                                >
                                    #{{ index + 1 }}
                                </span>
                                <div>
                                    <p class="font-bold text-slate-800 text-sm">{{ item.nama }}</p>
                                    <p class="text-xs text-slate-500">{{ item.nomor_peserta }} • {{ item.asal_instansi }}</p>
                                </div>
                            </div>

                            <div class="text-right">
                                <span class="font-bold text-slate-900 text-sm">{{ item.votings_count }} Suara</span>
                                <span class="text-xs text-slate-500 block">{{ hitungPersen(item.votings_count, totalSuaraSenduk) }}%</span>
                            </div>
                        </div>

                        <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                            <div
                                class="bg-pink-600 h-2 rounded-full transition-all duration-500"
                                :style="{ width: hitungPersen(item.votings_count, totalSuaraSenduk) + '%' }"
                            ></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </PemilihLayout>
</template>
