<script setup lang="ts">
import { t } from '@/lib/translate';
import { useIntersectionObserver } from '@vueuse/core';
import { ref, useTemplateRef } from 'vue';
import ServiceIcon from '@/components/ServiceIcon.vue';
import type { HomeService } from '@/types';

defineProps<{ services: HomeService[] }>();

// Blurred shapes that drift over the background and look like liquid waves.
const waves = [
    'top-1/12 -left-1/4 h-1/8 w-full rotate-12 animate-liquid bg-rose-900 blur-2xl',
    'top-1/3 -left-1/3 h-1/6 w-full rotate-12 animate-liquid-reverse bg-red-900 blur-2xl',
    'top-3/5 -left-1/4 h-1/8 w-3/4 -rotate-12 animate-liquid bg-rose-800 blur-2xl',
    'top-4/5 left-1/3 h-1/7 w-full rotate-12 animate-liquid-reverse bg-red-900 blur-2xl',
    'top-1/2 left-1/4 h-1/8 w-1/2 -rotate-6 animate-liquid bg-rose-400 blur-3xl',
    'top-0 left-1/4 h-6 w-full -rotate-6 animate-liquid bg-amber-400 blur-md',
    'top-1/5 -left-1/4 h-4 w-full rotate-12 animate-liquid-reverse bg-amber-400 blur-md',
    'top-2/5 -left-1/3 h-5 w-full rotate-12 animate-liquid bg-yellow-400 blur-md',
    'top-7/10 left-1/5 h-6 w-full -rotate-12 animate-liquid-reverse bg-amber-400 blur-md',
    'top-9/10 -left-1/4 h-4 w-full rotate-6 animate-liquid bg-yellow-400 blur-md',
    'top-1/6 left-3/5 h-4 w-1/3 rotate-45 animate-liquid bg-white blur-sm',
    'top-1/2 left-7/10 h-6 w-1/2 rotate-60 animate-liquid-reverse bg-white blur-md',
    'top-3/4 left-3/5 h-3 w-1/3 rotate-75 animate-liquid bg-orange-100 blur-sm',
];

// The blurred cards are redrawn on every frame, so only animate while visible.
const section = useTemplateRef<HTMLElement>('section');
const isVisible = ref(false);

useIntersectionObserver(section, ([entry]) => {
    isVisible.value = entry?.isIntersecting ?? false;
});
</script>

<template>
    <section
        ref="section"
        class="relative isolate flex justify-center overflow-hidden bg-orange-500"
    >
        <div class="absolute inset-0 -z-10" aria-hidden="true">
            <div
                v-for="wave in waves"
                :key="wave"
                class="absolute rounded-full motion-reduce:animate-none"
                :class="[wave, { '[animation-play-state:paused]': !isVisible }]"
            />
        </div>
        <div
            class="mx-12 grid max-w-240 flex-1 grid-cols-1 content-start md:grid-cols-2 md:gap-x-2 lg:my-20"
        >
            <h2
                class="mt-12 mb-5 justify-self-center rounded-3xl bg-neutral-200/40 px-8 py-2 text-center section-title text-black backdrop-blur-2xl md:col-span-2 lg:mb-8"
            >
                {{ t('nav.services') }}
            </h2>
            <article
                v-for="service in services"
                :key="service.slug"
                class="mb-5 rounded-3xl bg-neutral-200/40 p-5 text-center text-black backdrop-blur-2xl backdrop-saturate-200 md:text-left lg:p-10"
            >
                <ServiceIcon
                    class="mx-auto my-5 size-13 md:mx-0"
                    :service="service.slug"
                />
                <h3 class="text-title-lg font-bold lg:text-headline-md">
                    {{ t(service.name) }}
                </h3>
                <ul class="mt-2.5">
                    <li
                        v-for="highlight in service.highlights"
                        :key="highlight"
                    >
                        {{ t(highlight) }}
                    </li>
                </ul>
            </article>
        </div>
    </section>
</template>
