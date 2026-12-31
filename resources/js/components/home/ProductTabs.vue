<script setup lang="ts">
import { computed, ref } from 'vue';
import { serviceTheme } from '@/lib/serviceTheme';
import type { Product } from '@/types';

const props = defineProps<{ products: Product[] }>();

const selectedIndex = ref(0);

const selected = computed(() => props.products[selectedIndex.value]);
</script>

<template>
    <section class="mt-16 lg:mt-36">
        <div class="relative lg:h-96">
            <Transition name="fade" mode="out-in">
                <!-- Four columns keep the title centred on the page, with the product next to it. -->
                <div
                    :key="selected.key"
                    class="relative bg-linear-to-r p-5 text-white lg:grid lg:h-96 lg:grid-cols-4 lg:items-center lg:gap-6"
                    :class="serviceTheme(selected.service).gradient"
                >
                    <img
                        :src="`/images/products/${selected.key}.svg`"
                        alt=""
                        class="mx-auto mb-4 h-72 lg:mr-0 lg:mb-0 lg:h-80 lg:-translate-y-12 lg:justify-self-end xl:h-96"
                    />
                    <h2
                        class="text-center text-2xl font-bold lg:col-span-2 lg:text-left lg:text-5xl xl:text-6xl 2xl:text-7xl"
                    >
                        {{ selected.title }}
                    </h2>
                </div>
            </Transition>
        </div>
        <div class="mt-10 hidden grid-cols-6 gap-3 px-10 lg:grid">
            <button
                v-for="(product, position) in products"
                :key="product.key"
                type="button"
                class="overflow-hidden rounded-3xl bg-linear-to-r p-9 text-2xl font-bold text-white transition duration-500 2xl:text-5xl"
                :class="[
                    serviceTheme(product.service).gradient,
                    position === selectedIndex
                        ? '-translate-y-1/4 opacity-100'
                        : 'opacity-40',
                ]"
                :aria-pressed="position === selectedIndex"
                @click="selectedIndex = position"
            >
                {{ product.name }}
            </button>
        </div>
        <div class="mt-3 flex flex-wrap justify-center gap-2 px-5 lg:hidden">
            <button
                v-for="(product, position) in products"
                :key="product.key"
                type="button"
                class="rounded-full border-2 border-black px-3 py-1"
                :class="{ 'bg-black text-white': position === selectedIndex }"
                :aria-pressed="position === selectedIndex"
                @click="selectedIndex = position"
            >
                {{ product.name }}
            </button>
        </div>
    </section>
</template>
