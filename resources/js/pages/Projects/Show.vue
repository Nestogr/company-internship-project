<script setup lang="ts">
import ServiceIcon from '@/components/ServiceIcon.vue';
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import { serviceTheme } from '@/lib/serviceTheme';
import type { Project } from '@/types';

const props = defineProps<{ project: Project }>();

const images = computed(() => {
    const directory = `/images/projects/${props.project.slug}`;

    return {
        tablet: `${directory}/tablet.svg`,
        desktop: `${directory}/desktop.svg`,
        mobile: `${directory}/mobile.svg`,
    };
});
</script>

<template>
    <Head :title="project.client" />

    <article class="container px-5 md:mx-auto md:px-10">
        <header class="mt-24 md:my-24 xl:mb-48">
            <h1 class="text-3xl font-bold md:text-5xl xl:text-7xl">
                {{ project.client }}
            </h1>
            <p class="my-3 text-2xl opacity-50 md:mt-8 xl:text-3xl">
                {{ project.headline }}
            </p>
        </header>

        <div class="flex md:gap-12 lg:gap-24 xl:gap-48">
            <p
                class="font-bold md:my-auto md:w-1/2 md:text-2xl lg:text-3xl xl:text-4xl 2xl:text-5xl"
            >
                {{ project.summary }}
            </p>
            <div class="hidden w-2/3 md:block">
                <img
                    class="mx-auto"
                    :src="images.tablet"
                    :alt="`${project.client} en una tableta`"
                />
            </div>
        </div>

        <div class="mt-5 md:mt-20 md:flex md:gap-12 lg:gap-24 xl:gap-48">
            <div class="hidden md:block md:w-1/2 xl:w-full">
                <img
                    :src="images.desktop"
                    :alt="`${project.client} en el ordenador`"
                />
            </div>
            <div class="md:my-auto md:w-2/3">
                <p
                    v-for="paragraph in project.story"
                    :key="paragraph"
                    class="mb-6 font-bold text-[#191919]/50 xl:text-2xl"
                >
                    {{ paragraph }}
                </p>
                <img
                    class="mx-auto mt-10 hidden md:block md:w-1/4 xl:mt-32 xl:w-1/2"
                    :src="images.mobile"
                    :alt="`${project.client} en el móvil`"
                />
            </div>
        </div>

        <div
            class="relative mx-auto mt-20 aspect-4/3 max-w-sm md:hidden"
            aria-hidden="true"
        >
            <img
                class="absolute right-2/5 bottom-0 h-full w-1/2"
                :src="images.desktop"
                alt=""
            />
            <img
                class="absolute right-1/10 bottom-0 h-1/2 w-2/5"
                :src="images.tablet"
                alt=""
            />
            <img
                class="absolute right-1/20 bottom-0 h-1/3 w-1/8"
                :src="images.mobile"
                alt=""
            />
        </div>

        <section
            class="mt-20 rounded-3xl md:flex md:gap-12 md:bg-gray-200 md:px-10 md:py-8 lg:gap-24 xl:mt-48 xl:gap-48 xl:px-24 xl:py-16"
        >
            <h2
                class="mb-3 self-center text-center font-bold md:mb-0 md:w-1/2 md:text-3xl xl:text-5xl"
            >
                Servicios implicados en el desarrollo de este proyecto.
            </h2>
            <ul class="space-y-4 self-center md:w-1/2">
                <li
                    v-for="item in project.services"
                    :key="item.key"
                    class="flex items-center gap-8 rounded-3xl p-3 md:p-4"
                    :class="serviceTheme(item.service).overlay"
                >
                    <ServiceIcon
                        class="size-12"
                        :service="item.service"
                        :item="item.key"
                    />
                    <span class="text-lg font-bold text-white xl:text-2xl">
                        {{ item.name }}
                    </span>
                </li>
            </ul>
        </section>
    </article>
</template>
