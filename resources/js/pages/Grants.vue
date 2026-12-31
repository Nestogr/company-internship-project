<script setup lang="ts">
import { t } from '@/lib/translate';
import { BanknotesIcon } from '@heroicons/vue/24/outline';
import { Head, Link } from '@inertiajs/vue3';
import { project as contactProject } from '@/routes/contact';
</script>

<template>
    <Head :title="t('grants.title')" />

    <div class="flex flex-col px-5 text-center">
        <BanknotesIcon
            class="mx-auto size-40 text-yellow-700 lg:size-64"
            aria-hidden="true"
        />
        <h1
            class="mt-11 mb-6 text-5xl font-bold text-yellow-700 md:text-8xl xl:mt-40 xl:text-[180px] xl:leading-none 2xl:text-[228px]"
        >
            {{ t('grants.name') }}
        </h1>
        <p class="mb-24 md:text-title-lg lg:mx-32 lg:px-10 xl:mx-40 2xl:mx-96">
            {{ t('grants.intro') }}
        </p>
        <Link
            :href="contactProject()"
            class="mx-auto rounded-full bg-yellow-400 px-10 py-4 md:px-8 md:py-6"
        >
            {{ t('grants.more') }}
        </Link>
    </div>
</template>
