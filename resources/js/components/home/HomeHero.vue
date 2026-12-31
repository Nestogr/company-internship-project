<script setup lang="ts">
import { t } from '@/lib/translate';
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
        <p class="mt-6 font-bold text-gray-600 uppercase md:text-title-lg">
            {{ page.props.name }}
        </p>
        <h1
            class="my-10 font-serif text-headline-lg md:text-display-lg md:font-bold"
        >
            {{ t('home.headline') }}
        </h1>
    </header>
</template>
