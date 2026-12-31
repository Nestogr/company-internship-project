<script setup lang="ts">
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
    <Head title="Servicios" />

    <header class="container mx-auto mt-14 mb-24 p-6">
        <h1 class="mb-5 text-3xl font-bold lg:text-7xl">Servicios</h1>
        <p class="font-bold lg:text-2xl">
            Reunimos en un mismo equipo desarrollo de software a medida,
            contenidos digitales, diseño gráfico y comunicación.
        </p>
    </header>
    <ServiceCards :cards="cards" />
</template>
