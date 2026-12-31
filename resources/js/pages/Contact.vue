<script setup lang="ts">
import { t } from '@/lib/translate';
import { Head, useForm } from '@inertiajs/vue3';
import ConsentCheckbox from '@/components/ConsentCheckbox.vue';
import ContactFields from '@/components/ContactFields.vue';
import FormFooter from '@/components/FormFooter.vue';
import GradientHeader from '@/components/GradientHeader.vue';
import { store } from '@/routes/contact';

defineProps<{ heading: string; intro?: string }>();

// A page option rather than `setLayoutProps`, which server rendering ignores.
defineOptions({
    layout: { backgroundClass: 'bg-brand' },
});

const form = useForm({
    name: '',
    email: '',
    message: '',
    privacy_consent: false,
});

function submit(): void {
    form.submit(store(), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}
</script>

<template>
    <Head :title="t(heading)" />

    <GradientHeader :title="t(heading)" :intro="intro ? t(intro) : undefined" />

    <div class="mx-auto max-w-3xl p-5">
        <form class="form-panel" @submit.prevent="submit">
            <ContactFields
                v-model:name="form.name"
                v-model:email="form.email"
                v-model:message="form.message"
                :errors="form.errors"
            />
            <div class="mt-10">
                <ConsentCheckbox
                    v-model="form.privacy_consent"
                    :error="form.errors.privacy_consent"
                    required
                >
                    {{ t('contact.privacy') }}
                </ConsentCheckbox>
            </div>
            <FormFooter
                :processing="form.processing"
                :success="form.wasSuccessful"
                :success-text="t('contact.success')"
            />
        </form>
    </div>
</template>
