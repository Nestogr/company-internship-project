<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <header class="mx-auto my-24 px-5 text-center lg:my-32">
        <img
            class="mx-auto size-24 md:size-40"
            src="/images/brand/mark.svg"
            alt=""
        />
        <p class="mt-6 text-lg font-bold text-gray-400 uppercase md:text-2xl">
            {{ page.props.name }}
        </p>
        <h1 class="my-10 font-serif text-3xl md:text-7xl md:font-bold">
            Ideas que toman forma
        </h1>
    </header>
</template>
