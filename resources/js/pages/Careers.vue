<script setup lang="ts">
import CollapsePanel from '@/components/CollapsePanel.vue';
import GradientHeader from '@/components/GradientHeader.vue';
import ServiceIcon from '@/components/ServiceIcon.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import JobApplicationForm from '@/components/JobApplicationForm.vue';
import type { Vacancy } from '@/types';

defineProps<{ vacancies: Vacancy[] }>();

const selected = ref<Vacancy | null>(null);

// A page option rather than `setLayoutProps`, which server rendering ignores.
defineOptions({
    layout: { backgroundClass: 'bg-brand' },
});
</script>

<template>
    <Head title="Trabaja con nosotros" />

    <GradientHeader
        title="Disponibilidad de vacantes"
        intro="Buscamos personas curiosas, que disfruten aprendiendo y que cuiden su trabajo tanto como a sus compañeros."
    />

    <section
        class="mx-auto max-w-3xl px-6 text-center text-white"
        aria-live="polite"
    >
        <CollapsePanel :open="selected !== null">
            <Transition name="rise" mode="out-in">
                <div v-if="selected" :key="selected.title" class="py-10">
                    <h2 class="mb-3 text-xl font-bold lg:text-5xl">
                        {{ selected.title }}
                    </h2>
                    <p class="lg:text-2xl">{{ selected.description }}</p>
                </div>
            </Transition>
        </CollapsePanel>
    </section>

    <ul
        class="mx-auto mt-8 grid max-w-3xl grid-cols-1 gap-2 px-5 md:grid-cols-2 md:gap-x-6"
    >
        <li v-for="vacancy in vacancies" :key="vacancy.title">
            <button
                type="button"
                class="flex w-full gap-4 rounded-xl px-5 py-2.5 text-left transition duration-300 motion-reduce:transition-none"
                :class="[
                    selected?.title === vacancy.title
                        ? 'bg-gray-400'
                        : 'bg-gray-400/70 hover:bg-gray-400',
                    {
                        'opacity-40':
                            selected && selected.title !== vacancy.title,
                    },
                ]"
                :aria-pressed="selected?.title === vacancy.title"
                @click="selected = vacancy"
            >
                <ServiceIcon class="size-10" :service="vacancy.service" />
                <span class="self-center text-lg text-white">
                    {{ vacancy.title }}
                </span>
            </button>
        </li>
    </ul>

    <JobApplicationForm />
</template>
