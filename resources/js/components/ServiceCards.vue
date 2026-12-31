<script setup lang="ts">
import { t } from '@/lib/translate';
import { ArrowRightIcon, MinusIcon, PlusIcon } from '@heroicons/vue/24/outline';
import CollapsePanel from '@/components/CollapsePanel.vue';
import ServiceIcon from '@/components/ServiceIcon.vue';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps<{
    cards: {
        key: string;
        name: string;
        tagline: string;
        description: string;
        icon: { service: string; item?: string };
        background: string;
        href?: string;
    }[];
}>();

const expandedKey = ref<string | null>(null);

function toggle(key: string): void {
    expandedKey.value = expandedKey.value === key ? null : key;
}
</script>

<template>
    <div class="space-y-5 px-5 md:px-20 lg:space-y-24">
        <article
            v-for="card in cards"
            :key="card.key"
            class="rounded-3xl md:flex lg:mx-auto lg:max-w-3xl"
            :class="card.background"
        >
            <div class="md:order-last md:w-1/2">
                <div class="pt-10">
                    <ServiceIcon
                        v-bind="card.icon"
                        class="mx-auto size-36 lg:size-56"
                    />
                </div>
                <div class="my-5 mr-5 flex min-h-8 justify-end">
                    <Link
                        v-if="card.href"
                        :href="card.href"
                        class="text-base text-black underline"
                    >
                        {{ t('services.explore') }}
                        <ArrowRightIcon
                            class="inline size-5"
                            aria-hidden="true"
                        />
                        <span class="sr-only">{{ t(card.name) }}</span>
                    </Link>
                </div>
            </div>
            <div
                class="rounded-b-3xl bg-black/60 px-6 py-8 text-white md:w-1/2 md:rounded-l-3xl md:rounded-br-none"
            >
                <h2
                    class="mb-5 font-medium transition-all duration-500 motion-reduce:transition-none lg:text-headline-md"
                    :class="
                        expandedKey === card.key
                            ? 'text-title-lg'
                            : 'text-headline-md'
                    "
                >
                    {{ t(card.name) }}
                </h2>
                <CollapsePanel :open="expandedKey !== card.key">
                    <p class="lg:text-title-lg">{{ t(card.tagline) }}</p>
                </CollapsePanel>
                <CollapsePanel :open="expandedKey === card.key">
                    <p>{{ t(card.description) }}</p>
                </CollapsePanel>
                <button
                    type="button"
                    class="mt-32 flex items-center gap-3 text-gray-300"
                    :aria-expanded="expandedKey === card.key"
                    @click="toggle(card.key)"
                >
                    <span
                        class="flex size-8 items-center justify-center rounded-full text-2xl text-black"
                        :class="card.background"
                        aria-hidden="true"
                    >
                        <component
                            :is="
                                expandedKey === card.key ? MinusIcon : PlusIcon
                            "
                            class="size-5"
                        />
                    </span>
                    {{
                        expandedKey === card.key
                            ? t('services.less')
                            : t('services.more')
                    }}
                </button>
            </div>
        </article>
    </div>
</template>
