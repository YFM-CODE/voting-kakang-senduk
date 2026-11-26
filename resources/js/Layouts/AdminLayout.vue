<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const flash = computed(() => page.props.flash || {});
</script>

<template>
    <div class="min-h-screen bg-slate-100 flex flex-col">
        <!-- Navbar Admin -->
        <nav class="bg-indigo-950 text-white shadow sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center space-x-6">
                    <Link :href="route('admin.index')" class="flex items-center space-x-2">
                        <span class="bg-amber-500 text-indigo-950 font-extrabold px-2.5 py-1 rounded-lg text-sm">
                            ADMIN
                        </span>
                        <span class="font-bold text-lg tracking-wide">Kakang & Senduk</span>
                    </Link>

                    <div class="hidden md:flex items-center space-x-1">
                        <Link
                            :href="route('admin.index')"
                            :class="route().current('admin.index') ? 'bg-indigo-800 text-white font-semibold' : 'text-indigo-200 hover:bg-indigo-900'"
                            class="px-3.5 py-2 rounded-lg text-sm transition"
                        >
                            Ringkasan & Klasemen
                        </Link>
                        <Link
                            :href="route('admin.kontestan.index')"
                            :class="route().current('admin.kontestan.*') ? 'bg-indigo-800 text-white font-semibold' : 'text-indigo-200 hover:bg-indigo-900'"
                            class="px-3.5 py-2 rounded-lg text-sm transition"
                        >
                            Data Kontestan
                        </Link>
                        <Link
                            :href="route('admin.periode.index')"
                            :class="route().current('admin.periode.*') ? 'bg-indigo-800 text-white font-semibold' : 'text-indigo-200 hover:bg-indigo-900'"
                            class="px-3.5 py-2 rounded-lg text-sm transition"
                        >
                            Periode Voting
                        </Link>
                        <Link
                            :href="route('admin.pemilih.index')"
                            :class="route().current('admin.pemilih.*') ? 'bg-indigo-800 text-white font-semibold' : 'text-indigo-200 hover:bg-indigo-900'"
                            class="px-3.5 py-2 rounded-lg text-sm transition"
                        >
                            Data Pemilih
                        </Link>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <span class="text-sm text-indigo-200 hidden sm:inline">{{ user?.name }}</span>
                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition"
                    >
                        Keluar
                    </Link>
                </div>
            </div>
        </nav>

        <!-- Notifikasi Flash -->
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div v-if="flash.success" class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                {{ flash.success }}
            </div>
            <div v-if="flash.error" class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-xl text-sm font-medium">
                {{ flash.error }}
            </div>
        </div>

        <!-- Konten -->
        <main class="flex-1 max-w-7xl mx-auto w-full py-6 px-4 sm:px-6 lg:px-8">
            <slot />
        </main>
    </div>
</template>
