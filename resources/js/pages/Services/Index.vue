<script setup lang="ts">
import { t } from '@/lib/translate';
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import ServiceCards from '@/components/ServiceCards.vue';
import { serviceTheme } from '@/lib/serviceTheme';
import { show } from '@/routes/services';
import type { Service } from '@/types';

const props = defineProps<{ services: Service[] }>();

const cards = computed(() =>
    props.services.map((service) => ({
        key: service.slug,
        name: service.name,
        tagline: service.tagline,
        description: service.summary,
        icon: { service: service.slug },
        background: serviceTheme(service.slug).background,
        href: show(service.slug).url,
    })),
);
</script>

<template>
    <Head :title="t('nav.services')" />

    <header class="container mx-auto mt-14 mb-24 p-6">
        <h1 class="mb-5 page-title">{{ t('nav.services') }}</h1>
        <p class="font-bold lg:text-title-lg">
            {{ t('services.intro') }}
        </p>
    </header>
    <ServiceCards :cards="cards" />
</template>
