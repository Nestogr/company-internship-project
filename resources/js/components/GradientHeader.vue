<script setup lang="ts">
defineProps<{ title: string; intro?: string }>();
</script>

<template>
    <header class="mx-auto mt-14 max-w-5xl p-6 text-center">
        <h1 class="mb-5 page-title text-white md:mt-6">
            {{ title }}
        </h1>
        <p
            v-if="intro"
            class="mx-auto max-w-3xl font-bold text-white lg:text-title-lg"
        >
            {{ intro }}
        </p>
    </header>
</template>
