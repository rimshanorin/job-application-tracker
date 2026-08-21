<script setup>
defineProps({
    application: Object,
});
</script>

<template>
    <div class="p-10">
        <h1 class="text-3xl font-bold">
            Application Details
        </h1>

        <pre class="mt-6">
{{ application }}
        </pre>
    </div>
</template>
