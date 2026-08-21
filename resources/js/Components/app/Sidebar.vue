<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();

const navigation = [
    {
        name: 'Dashboard',
        href: '/dashboard',
    },
    {
        name: 'Applications',
        href: '/applications',
    },
];
</script>

<template>
    <aside
        class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-gray-200 bg-white"
    >
        <!-- Logo -->
        <div class="flex h-16 items-center border-b border-gray-200 px-6">
            <Link href="/dashboard" class="text-xl font-bold text-gray-900">
                JobTracker
            </Link>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 space-y-2 p-4">
            <Link
                v-for="item in navigation"
                :key="item.name"
                :href="item.href"
                class="block rounded-lg px-4 py-3 text-sm font-medium transition"
                :class="
                    page.url.startsWith(item.href)
                        ? 'bg-gray-900 text-white'
                        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'
                "
            >
                {{ item.name }}
            </Link>
        </nav>

        <!-- Bottom -->
        <div class="border-t border-gray-200 p-4">
            <p class="text-sm text-gray-500">
                Job Application Tracker
            </p>
        </div>
    </aside>
</template>
