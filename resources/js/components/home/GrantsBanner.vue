<script setup lang="ts">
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
        title: 'Lorem Ipsum',
        body: 'Solicita la ayuda para tu proyecto con nosotros',
    },
    {
        icon: DocumentCheckIcon,
        title: 'Sin papeleo',
        body: 'Preparamos la solicitud y la justificación contigo',
    },
    {
        icon: AdjustmentsHorizontalIcon,
        title: 'A tu medida',
        body: 'Revisamos qué convocatorias encajan con tu negocio',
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
                <h2
                    class="font-bold text-yellow-400 md:col-start-1 md:row-start-1 md:mt-10 md:text-xl"
                >
                    {{ slides[index].title }}
                </h2>
                <p
                    class="text-xl font-bold md:col-start-1 md:row-start-2 lg:text-5xl"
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
