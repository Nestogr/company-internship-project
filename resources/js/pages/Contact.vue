<script setup lang="ts">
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
    <Head :title="heading" />

    <GradientHeader :title="heading" :intro="intro" />

    <div class="mx-auto max-w-3xl p-5">
        <form
            class="rounded-3xl bg-gray-400/70 p-5 text-white"
            @submit.prevent="submit"
        >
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
                    He sido informado y acepto el tratamiento de mis datos
                    personales conforme al Reglamento (UE) 2016/679 para atender
                    mi consulta.*
                </ConsentCheckbox>
            </div>
            <FormFooter
                :processing="form.processing"
                :success="form.wasSuccessful"
                success-text="Hemos recibido tu mensaje. ¡Gracias!"
            />
        </form>
    </div>
</template>
