<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref, useTemplateRef } from 'vue';
import ConsentCheckbox from '@/components/ConsentCheckbox.vue';
import ContactFields from '@/components/ContactFields.vue';
import FormFooter from '@/components/FormFooter.vue';
import FormField from '@/components/FormField.vue';
import { store } from '@/routes/careers/applications';

const form = useForm({
    name: '',
    email: '',
    message: '',
    attachment: null as File | null,
    privacy_consent: false,
    marketing_consent: false,
});

const isOpen = ref(false);
const fileInput = useTemplateRef<HTMLInputElement>('fileInput');

const maxAttachmentBytes = 5 * 1024 * 1024;

// Checked here too: PHP's upload limits can reject a file before validation.
function selectFile(event: Event): void {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;
    const isTooLarge = file !== null && file.size > maxAttachmentBytes;

    form.clearErrors('attachment');
    form.attachment = isTooLarge ? null : file;

    if (isTooLarge) {
        input.value = '';
        form.setError('attachment', 'El archivo no puede superar los 5 MB.');
    }
}

function submit(): void {
    form.submit(store(), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();

            if (fileInput.value) {
                fileInput.value.value = '';
            }
        },
    });
}
</script>

<template>
    <div class="mt-12">
        <div class="flex justify-center lg:hidden">
            <button
                type="button"
                class="size-10 rounded-full bg-gray-400/80 text-white"
                :aria-expanded="isOpen"
                aria-label="Mostrar formulario"
                @click="isOpen = !isOpen"
            >
                <span aria-hidden="true">{{ isOpen ? '↑' : '↓' }}</span>
            </button>
        </div>

        <div
            class="mx-auto mt-5 max-w-3xl p-5 lg:block"
            :class="isOpen ? 'block' : 'hidden'"
        >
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
                <FormField
                    id="attachment"
                    label="Adjuntar archivo (PDF o Word, máximo 5 MB)"
                    :error="form.errors.attachment"
                >
                    <input
                        id="attachment"
                        ref="fileInput"
                        class="w-full rounded-3xl bg-gray-300/60 p-2 file:mr-4 file:rounded-3xl file:border-0 file:bg-gray-500 file:px-4 file:py-2 file:text-white"
                        type="file"
                        accept=".pdf,.doc,.docx"
                        @change="selectFile"
                    />
                </FormField>
                <div class="mt-10">
                    <ConsentCheckbox
                        v-model="form.privacy_consent"
                        :error="form.errors.privacy_consent"
                        required
                    >
                        He sido informado y acepto el tratamiento de mis datos
                        personales conforme al Reglamento (UE) 2016/679 para
                        gestionar mi candidatura.*
                    </ConsentCheckbox>
                </div>
                <div class="mt-4">
                    <ConsentCheckbox v-model="form.marketing_consent">
                        Quiero recibir comunicaciones comerciales (opcional).
                    </ConsentCheckbox>
                </div>
                <FormFooter
                    :processing="form.processing"
                    :success="form.wasSuccessful"
                    success-text="Hemos recibido tu candidatura. ¡Gracias!"
                />
            </form>
        </div>
    </div>
</template>
