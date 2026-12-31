<script setup lang="ts">
import { t } from '@/lib/translate';
import ServiceIcon from '@/components/ServiceIcon.vue';
import { Link } from '@inertiajs/vue3';
import { show } from '@/routes/projects';
import type { ProjectSummary } from '@/types';

defineProps<{ project: ProjectSummary }>();
</script>

<template>
    <article class="mt-6 rounded-3xl bg-white px-4 py-3">
        <Link :href="show(project.slug)" tabindex="-1">
            <img
                class="w-full md:rounded-3xl"
                :src="`/images/projects/${project.slug}/cover.svg`"
                :alt="t('projects.cover', { client: project.client })"
            />
        </Link>
        <div class="my-2.5 flex items-center justify-end gap-2">
            <p
                class="mr-auto hidden font-medium md:block lg:my-4 lg:text-title-lg"
            >
                {{ project.client }}
            </p>
            <ServiceIcon
                v-for="item in project.services"
                :key="item.key"
                class="size-12"
                :service="item.service"
                :item="item.key"
                :label="t(item.name)"
            />
        </div>
        <h2 class="text-title-lg font-bold lg:mb-4 lg:text-headline-md">
            <Link :href="show(project.slug)">{{ project.headline }}</Link>
        </h2>
        <p class="my-2.5 font-medium md:hidden">{{ project.client }}</p>
        <p class="lg:mb-10">{{ project.summary }}</p>
    </article>
</template>
