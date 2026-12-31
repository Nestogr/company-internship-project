<script setup lang="ts">
import { t } from '@/lib/translate';
import { Head, Link } from '@inertiajs/vue3';
import { project as contactProject } from '@/routes/contact';
import FeaturedProjects from '@/components/home/FeaturedProjects.vue';
import GrantsBanner from '@/components/home/GrantsBanner.vue';
import HomeHero from '@/components/home/HomeHero.vue';
import ProductTabs from '@/components/home/ProductTabs.vue';
import ServicesShowcase from '@/components/home/ServicesShowcase.vue';
import type { HomeService, Product, ProjectSummary } from '@/types';

defineProps<{
    services: HomeService[];
    projects: ProjectSummary[];
    products: Product[];
}>();
</script>

<template>
    <Head :title="t('home.title')" />

    <HomeHero />
    <ServicesShowcase :services="services" />
    <GrantsBanner />
    <FeaturedProjects
        v-if="projects.length"
        :projects="projects"
        :services="services"
    />
    <ProductTabs v-if="products.length" :products="products" />

    <section
        class="mt-16 flex flex-col items-center px-5 text-center md:px-28 lg:mt-24 xl:mx-40 xl:px-40"
    >
        <h2 class="mb-6 section-title lg:mb-12">
            {{ t('home.cta') }}
        </h2>
        <Link :href="contactProject()" class="btn-outline">
            {{ t('home.write') }}
        </Link>
    </section>
</template>
