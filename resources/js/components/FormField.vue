<script setup lang="ts">
defineProps<{ id: string; label: string; error?: string }>();
</script>

<template>
    <div class="mt-5">
        <label class="mb-2.5 block" :for="id">{{ label }}</label>
        <slot />
        <p v-if="error" class="mt-1 font-bold">{{ error }}</p>
    </div>
</template>
