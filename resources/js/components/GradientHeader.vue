<script setup lang="ts">
defineProps<{ title: string; intro?: string }>();
</script>

<template>
    <header class="mx-auto mt-14 max-w-5xl p-6 text-center">
        <h1
            class="mb-5 bg-linear-to-r from-amber-500 to-red-600 bg-clip-text text-3xl font-bold text-transparent md:mt-6 lg:text-7xl"
        >
            {{ title }}
        </h1>
        <p
            v-if="intro"
            class="mx-auto max-w-3xl text-lg font-bold text-white lg:text-2xl"
        >
            {{ intro }}
        </p>
    </header>
</template>
