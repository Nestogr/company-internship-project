<script setup lang="ts">
defineProps<{ error?: string; required?: boolean }>();

const checked = defineModel<boolean>({ required: true });
</script>

<template>
    <label class="flex items-center gap-3 text-xs">
        <input
            v-model="checked"
            class="size-8 shrink-0 rounded-lg border-4 border-white bg-transparent"
            type="checkbox"
            :required="required"
        />
        <span><slot /></span>
    </label>
    <p v-if="error" class="mt-1 font-bold">{{ error }}</p>
</template>
