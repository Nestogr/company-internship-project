<script setup lang="ts">
import ServiceIcon from '@/components/ServiceIcon.vue';
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import ServiceCards from '@/components/ServiceCards.vue';
import { serviceTheme } from '@/lib/serviceTheme';
import type { Service } from '@/types';

const props = defineProps<{ service: Service }>();

const theme = computed(() => serviceTheme(props.service.slug));

const cards = computed(() =>
    props.service.items.map((item) => ({
        ...item,
        icon: { service: props.service.slug, item: item.key },
        background: theme.value.background,
    })),
);
</script>

<template>
    <Head :title="service.name" />

    <header class="mt-24 mb-10 flex flex-col items-center lg:flex-row">
        <div class="mx-auto px-1 text-center lg:text-left">
            <h1 class="mb-3 text-3xl font-bold lg:text-5xl xl:text-7xl">
                {{ service.name }}
            </h1>
            <p
                class="mt-3 text-xl font-bold lg:text-3xl xl:text-5xl"
                :class="theme.text"
            >
                {{ service.tagline }}
            </p>
        </div>
        <div class="mt-5 lg:w-1/3">
            <ServiceIcon
                :service="service.slug"
                class="mx-auto size-40 lg:size-56 xl:size-96"
            />
        </div>
    </header>
    <!-- Keyed so the expanded card resets when switching services. -->
    <ServiceCards :key="service.slug" :cards="cards" />
</template>
