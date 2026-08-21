<script setup>
import Sidebar from '@/Components/app/Sidebar.vue';
import Navbar from '@/Components/app/Navbar.vue';
</script>

<template>
    <div class="min-h-screen bg-gray-50">
        <!-- Sidebar -->
        <Sidebar />

        <!-- Navbar -->
        <Navbar />

        <!-- Main Content -->
        <main class="ml-64 min-h-screen pt-16">
            <div class="p-8">
                <slot />
            </div>
        </main>
    </div>
</template>
