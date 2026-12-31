<script setup lang="ts">
import { t } from '@/lib/translate';
defineProps<{ count: number; current: number }>();

const emit = defineEmits<{ select: [index: number] }>();
</script>

<template>
    <div class="flex justify-center gap-4">
        <button
            v-for="position in count"
            :key="position"
            type="button"
            class="size-5 rounded-full"
            :class="position - 1 === current ? 'bg-black' : 'bg-gray-500'"
            :aria-label="t('carousel.go_to', { position })"
            :aria-current="position - 1 === current"
            @click="emit('select', position - 1)"
        />
    </div>
</template>
