<script setup lang="ts">
import { Head, useRemember } from '@inertiajs/vue3';
import { computed, reactive } from 'vue';
import ProjectCard from '@/components/ProjectCard.vue';
import type { ProjectSummary, ServiceLink } from '@/types';

const props = defineProps<{
    projects: ProjectSummary[];
    services: ServiceLink[];
}>();

// Kept in the history entry, so going back from a project restores it.
const view = useRemember(reactive({ filter: 'all' }), 'projects-filter') as {
    filter: string;
};

const options = computed(() => [
    { value: 'all', label: 'Todos' },
    ...props.services.map((service) => ({
        value: service.slug,
        label: service.name,
    })),
]);

const visibleProjects = computed(() =>
    view.filter === 'all'
        ? props.projects
        : props.projects.filter((project) =>
              project.services.some((item) => item.service === view.filter),
          ),
);
</script>

<template>
    <Head title="Proyectos" />

    <div class="lg:mx-10 xl:mx-20 2xl:mx-40">
        <header class="mt-20 px-6">
            <h1 class="mb-1 text-3xl font-bold lg:mb-10 lg:text-7xl">
                Proyectos
            </h1>
            <p class="font-bold lg:w-2/3 lg:text-2xl lg:font-normal">
                Partimos de lo que necesita cada cliente y trabajamos en ciclos
                cortos para mejorar la solución hasta que encaja.
            </p>
        </header>

        <div class="mt-10 px-6 lg:hidden">
            <label class="sr-only" for="project-filter">
                Filtrar por servicio
            </label>
            <select
                id="project-filter"
                v-model="view.filter"
                class="block w-full rounded-3xl border-2 border-black bg-transparent px-4"
            >
                <option
                    v-for="option in options"
                    :key="option.value"
                    :value="option.value"
                >
                    {{ option.label }}
                </option>
            </select>
        </div>
        <div
            class="my-10 hidden flex-wrap justify-center gap-x-6 gap-y-3 lg:flex"
        >
            <template v-for="(option, index) in options" :key="option.value">
                <button
                    type="button"
                    class="rounded-full border-2 border-black px-6 py-2 transition-colors duration-300 2xl:text-xl"
                    :class="{
                        'bg-black text-white': view.filter === option.value,
                    }"
                    :aria-pressed="view.filter === option.value"
                    @click="view.filter = option.value"
                >
                    {{ option.label }}
                </button>
                <!-- "All" sits on its own row -->
                <span v-if="index === 0" class="w-full" aria-hidden="true" />
            </template>
        </div>
    </div>

    <Transition name="rise" mode="out-in">
        <!-- Keyed by the filter, so the whole list fades out and the new one slides in. -->
        <div :key="view.filter">
            <div
                class="mx-auto grid max-w-md items-start gap-x-20 px-6 md:max-w-lg lg:max-w-2xl 2xl:max-w-7xl 2xl:grid-cols-2"
            >
                <ProjectCard
                    v-for="project in visibleProjects"
                    :key="project.slug"
                    :project="project"
                />
            </div>
            <p
                v-if="visibleProjects.length === 0"
                class="mx-auto my-16 max-w-3xl px-6 text-center text-xl font-medium lg:text-2xl"
            >
                Todavía no hay proyectos publicados en esta categoría.
            </p>
        </div>
    </Transition>
</template>
