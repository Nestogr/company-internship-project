<script setup lang="ts">
import { t } from '@/lib/translate';
import ServiceIcon from '@/components/ServiceIcon.vue';
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import CarouselArrow from '@/components/CarouselArrow.vue';
import { useCarousel } from '@/composables/useCarousel';
import { show } from '@/routes/projects';
import type { ProjectSummary, HomeService } from '@/types';

const props = defineProps<{
    projects: ProjectSummary[];
    services: HomeService[];
}>();

const { index, next, previous } = useCarousel(
    () => props.projects.length,
    'slider',
);

const project = computed(() => props.projects[index.value]);

const involved = computed(
    () => new Set(project.value.services.map((item) => item.service)),
);
</script>

<template>
    <section ref="slider" class="mt-16 lg:mt-24">
        <h2 class="mb-5 text-center section-title lg:mb-12">
            {{ t('home.projects') }}
        </h2>
        <div class="px-5">
            <div
                class="mx-auto max-w-xl bg-white p-2.5 md:grid md:max-w-5xl md:grid-cols-2 md:gap-3 md:bg-transparent md:p-0"
            >
                <div class="relative aspect-4/3 md:order-last md:aspect-auto">
                    <Transition name="fade" mode="out-in">
                        <img
                            :key="project.slug"
                            class="absolute inset-0 size-full object-cover md:rounded-3xl"
                            :src="`/images/projects/${project.slug}/cover.svg`"
                            :alt="
                                t('projects.cover', { client: project.client })
                            "
                        />
                    </Transition>
                    <div
                        class="absolute inset-x-0 bottom-3 flex justify-center gap-24"
                    >
                        <CarouselArrow direction="previous" @click="previous" />
                        <CarouselArrow direction="next" @click="next" />
                    </div>
                </div>
                <div class="flex flex-col">
                    <Transition name="fade" mode="out-in">
                        <div
                            :key="project.slug"
                            class="md:flex-1 md:rounded-3xl md:bg-gray-50 md:p-10"
                        >
                            <h3
                                class="my-2.5 text-title-lg font-medium md:my-0 lg:text-headline-md"
                            >
                                {{ project.headline }}
                            </h3>
                            <p class="min-h-18 md:my-10 lg:min-h-21">
                                {{ project.summary }}
                            </p>
                            <Link
                                :href="show(project.slug)"
                                class="block text-right font-bold underline"
                            >
                                {{ t('projects.read_more') }}
                            </Link>
                        </div>
                    </Transition>
                    <ul
                        class="mt-3.5 flex gap-1 md:mt-10 md:gap-3 md:rounded-3xl md:bg-gray-50 md:p-3"
                    >
                        <li v-for="service in services" :key="service.slug">
                            <ServiceIcon
                                class="size-10 lg:size-14"
                                :class="
                                    involved.has(service.slug)
                                        ? 'opacity-100'
                                        : 'opacity-10'
                                "
                                :service="service.slug"
                                :label="
                                    involved.has(service.slug)
                                        ? t(service.name)
                                        : ''
                                "
                            />
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</template>
