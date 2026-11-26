<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const flash = computed(() => page.props.flash || {});
</script>

<template>
    <div class="min-h-screen bg-slate-50 flex flex-col">
        <!-- Navbar Utama Pemilih -->
        <nav class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center space-x-6">
                    <Link :href="route('pemilih.index')" class="flex items-center space-x-2">
                        <span class="w-8 h-8 rounded-lg bg-amber-600 text-white font-bold flex items-center justify-center">
                            KS
                        </span>
                        <span class="font-bold text-lg text-slate-800">Kakang & Senduk</span>
                    </Link>

                    <div class="hidden md:flex items-center space-x-1">
                        <Link
                            :href="route('pemilih.index')"
                            :class="route().current('pemilih.index') ? 'bg-amber-50 text-amber-700 font-semibold' : 'text-slate-600 hover:bg-slate-100'"
                            class="px-3.5 py-2 rounded-lg text-sm transition"
                        >
                            Daftar Kontestan & Voting
                        </Link>
                        <Link
                            :href="route('pemilih.klasemen')"
                            :class="route().current('pemilih.klasemen') ? 'bg-amber-50 text-amber-700 font-semibold' : 'text-slate-600 hover:bg-slate-100'"
                            class="px-3.5 py-2 rounded-lg text-sm transition"
                        >
                            Klasemen Sementara
                        </Link>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-slate-800">{{ user?.name }}</p>
                        <p class="text-xs text-slate-500">Pemilih Terdaftar</p>
                    </div>
                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium px-4 py-2 rounded-lg transition"
                    >
                        Keluar
                    </Link>
                </div>
            </div>

            <!-- Menu Mobile -->
            <div class="md:hidden border-t border-slate-100 px-4 py-2 flex space-x-2 bg-slate-50">
                <Link
                    :href="route('pemilih.index')"
                    :class="route().current('pemilih.index') ? 'bg-amber-600 text-white' : 'bg-white text-slate-700 border'"
                    class="flex-1 text-center py-1.5 rounded-lg text-xs font-semibold"
                >
                    Daftar Kontestan
                </Link>
                <Link
                    :href="route('pemilih.klasemen')"
                    :class="route().current('pemilih.klasemen') ? 'bg-amber-600 text-white' : 'bg-white text-slate-700 border'"
                    class="flex-1 text-center py-1.5 rounded-lg text-xs font-semibold"
                >
                    Klasemen
                </Link>
            </div>
        </nav>

        <!-- Notifikasi Flash Message -->
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div
                v-if="flash.success"
                class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium flex items-center justify-between shadow-sm"
            >
                <span>{{ flash.success }}</span>
            </div>
            <div
                v-if="flash.error"
                class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-xl text-sm font-medium flex items-center justify-between shadow-sm"
            >
                <span>{{ flash.error }}</span>
            </div>
        </div>

        <!-- Konten Utama -->
        <main class="flex-1 max-w-7xl mx-auto w-full py-6 px-4 sm:px-6 lg:px-8">
            <slot />
        </main>
    </div>
</template>
