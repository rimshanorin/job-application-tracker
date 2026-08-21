<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <header
        class="fixed left-64 right-0 top-0 z-40 flex h-16 items-center justify-between border-b border-gray-200 bg-white px-8"
    >
        <div>
            <h1 class="text-lg font-semibold text-gray-900">
                Job Application Tracker
            </h1>
        </div>

        <div class="flex items-center gap-4">
            <Link
                href="/profile"
                class="text-sm font-medium text-gray-600 hover:text-gray-900"
            >
                {{ page.props.auth.user.name }}
            </Link>
        </div>
    </header>
</template>
