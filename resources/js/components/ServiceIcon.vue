<script setup lang="ts">
import { computed } from 'vue';
import { serviceIcon, serviceTheme } from '@/lib/serviceTheme';

// The icon is the sub-service's when `item` is given; the colour is always the service's.
const props = defineProps<{ service: string; item?: string; label?: string }>();

const icon = computed(() => serviceIcon(props.item ?? props.service));
</script>

<template>
    <span
        class="flex shrink-0 items-center justify-center rounded-full border-2 border-white text-white"
        :class="serviceTheme(service).background"
        :role="label ? 'img' : undefined"
        :aria-label="label || undefined"
        :aria-hidden="label ? undefined : true"
        :title="label || undefined"
    >
        <component :is="icon" class="size-1/2" aria-hidden="true" />
    </span>
</template>
