<script setup lang="ts">
import { BanknotesIcon } from '@heroicons/vue/24/outline';
import { Head, Link } from '@inertiajs/vue3';
import { project as contactProject } from '@/routes/contact';
</script>

<template>
    <Head title="Subvenciones" />

    <div class="flex flex-col px-5 text-center">
        <BanknotesIcon
            class="mx-auto size-40 text-yellow-400 lg:size-64"
            aria-hidden="true"
        />
        <h1
            class="mt-11 mb-6 text-5xl font-bold text-yellow-400 md:text-8xl xl:mt-40 xl:text-[180px] xl:leading-none 2xl:text-[228px]"
        >
            Lorem Ipsum
        </h1>
        <p
            class="mb-24 text-lg md:text-3xl lg:mx-32 lg:px-10 xl:mx-40 2xl:mx-96"
        >
            Las ayudas a la digitalización cubren parte del coste de una web,
            una tienda online o una herramienta de gestión. Te explicamos los
            requisitos, preparamos contigo la solicitud y te acompañamos hasta
            justificar el proyecto.
        </p>
        <Link
            :href="contactProject()"
            class="mx-auto rounded-full bg-yellow-400 px-10 py-4 md:px-8 md:py-6 md:text-3xl"
        >
            Solicita más información
        </Link>
    </div>
</template>
