<script setup lang="ts">
import { ArrowLeftIcon, ArrowRightIcon } from '@heroicons/vue/24/outline';
defineProps<{ direction: 'previous' | 'next' }>();
</script>

<template>
    <button
        type="button"
        class="flex size-12 items-center justify-center rounded-full bg-white/90 text-black shadow-md"
        :aria-label="direction === 'previous' ? 'Anterior' : 'Siguiente'"
    >
        <component
            :is="direction === 'previous' ? ArrowLeftIcon : ArrowRightIcon"
            class="size-6"
            aria-hidden="true"
        />
    </button>
</template>
