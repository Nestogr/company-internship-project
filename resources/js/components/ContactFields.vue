<script setup lang="ts">
import { t } from '@/lib/translate';
import FormField from '@/components/FormField.vue';

defineProps<{
    errors: { name?: string; email?: string; message?: string };
}>();

const name = defineModel<string>('name', { required: true });
const email = defineModel<string>('email', { required: true });
const message = defineModel<string>('message', { required: true });

const fieldClasses =
    'w-full rounded-md border-0 bg-gray-300/80 p-2 text-gray-900';
</script>

<template>
    <FormField id="name" :label="t('form.name')" :error="errors.name">
        <input
            id="name"
            v-model="name"
            :class="fieldClasses"
            type="text"
            autocomplete="name"
            maxlength="100"
            required
        />
    </FormField>
    <FormField id="email" :label="t('form.email')" :error="errors.email">
        <input
            id="email"
            v-model="email"
            :class="fieldClasses"
            type="email"
            autocomplete="email"
            required
        />
    </FormField>
    <FormField id="message" :label="t('form.message')" :error="errors.message">
        <textarea
            id="message"
            v-model="message"
            :class="fieldClasses"
            rows="10"
            maxlength="3000"
            required
        />
    </FormField>
</template>
