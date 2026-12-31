<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps<{ processing: boolean; success: boolean; successText: string }>();

const page = usePage();
const throttleError = computed(() => page.props.errors.throttle);
</script>

<template>
    <div
        class="mt-10 flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between"
    >
        <p>*Campos obligatorios</p>
        <button
            type="submit"
            class="w-full rounded-full bg-white py-3 font-medium text-black lg:w-2/6 lg:py-5"
            :disabled="processing"
        >
            {{ processing ? 'Enviando…' : 'Enviar' }}
        </button>
    </div>
    <p v-if="throttleError" class="mt-4 font-bold" role="alert">
        {{ throttleError }}
    </p>
    <p v-if="success" class="mt-4 font-bold" role="status">{{ successText }}</p>
</template>
