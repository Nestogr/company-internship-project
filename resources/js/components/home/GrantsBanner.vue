<script setup lang="ts">
import { t } from '@/lib/translate';
import {
    AdjustmentsHorizontalIcon,
    BanknotesIcon,
    DocumentCheckIcon,
} from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';
import CarouselDots from '@/components/CarouselDots.vue';
import { useCarousel } from '@/composables/useCarousel';
import { grants } from '@/routes';

const slides = [
    {
        icon: BanknotesIcon,
        title: t('grants.name'),
        body: t('grants.slides.apply'),
    },
    {
        icon: DocumentCheckIcon,
        title: t('grants.slides.paperwork_title'),
        body: t('grants.slides.paperwork'),
    },
    {
        icon: AdjustmentsHorizontalIcon,
        title: t('grants.slides.tailored_title'),
        body: t('grants.slides.tailored'),
    },
];

const { index, transitionName, goTo } = useCarousel(
    () => slides.length,
    'banner',
);
</script>

<template>
    <section ref="banner" class="mt-16 overflow-hidden lg:mt-24">
        <Transition :name="transitionName" mode="out-in">
            <Link
                :key="index"
                :href="grants()"
                class="mx-auto grid max-w-3/4 grid-cols-1 rounded-3xl bg-white px-5 py-5 md:grid-cols-2"
            >
                <component
                    :is="slides[index].icon"
                    class="mx-auto size-32 text-yellow-400 md:col-start-2 md:row-span-2 md:row-start-1 md:self-center lg:size-48"
                    aria-hidden="true"
                />
                <h2 class="font-bold md:col-start-1 md:row-start-1 md:mt-10">
                    {{ slides[index].title }}
                </h2>
                <p
                    class="font-bold md:col-start-1 md:row-start-2 lg:text-title-lg"
                >
                    {{ slides[index].body }}
                </p>
            </Link>
        </Transition>
        <CarouselDots
            class="mt-3 lg:mt-6"
            :count="slides.length"
            :current="index"
            @select="goTo"
        />
    </section>
</template>
