<script setup lang="ts">
import { t } from '@/lib/translate';
import { Head, Link } from '@inertiajs/vue3';
import { careers } from '@/routes';
import type { TeamMember } from '@/types';

defineProps<{ team: TeamMember[] }>();
</script>

<template>
    <Head :title="t('nav.about')" />

    <header class="container mx-auto mt-14 mb-24 p-6">
        <h1 class="mb-5 page-title md:mt-6">{{ t('nav.about') }}</h1>
        <p class="font-bold lg:pr-10 lg:text-title-lg">
            {{ t('about.intro') }}
        </p>
    </header>

    <div class="px-5 md:px-20">
        <ul
            class="mx-auto max-w-7xl space-y-6 lg:grid lg:grid-cols-4 lg:gap-4 lg:space-y-0"
        >
            <li
                v-for="member in team"
                :key="member.slug"
                class="relative rounded-3xl bg-white md:mx-auto md:w-1/2 lg:w-full"
            >
                <img
                    :src="`/images/team/${member.slug}.svg`"
                    :alt="t('about.portrait', { name: member.name })"
                    class="aspect-14/15 w-full rounded-3xl object-cover"
                />
                <div
                    class="absolute bottom-0 w-full rounded-b-3xl bg-gray-600/95 px-3 py-2 text-white"
                >
                    <h2 class="text-title-lg font-bold">{{ member.name }}</h2>
                    <p class="text-sm">{{ member.role }}</p>
                </div>
            </li>
            <li
                class="flex flex-col items-center justify-center px-5 text-center"
            >
                <h2
                    class="mb-2 text-headline-md font-bold lg:max-xl:text-title-lg"
                >
                    {{ t('about.join') }}
                </h2>
                <p class="xl:text-title-lg">
                    {{ t('about.vacancies') }}
                </p>
                <Link :href="careers()" class="mt-6 btn-outline">
                    {{ t('nav.careers') }}
                </Link>
            </li>
        </ul>
    </div>
</template>
