<script setup lang="ts">
import AppFooter from '@/components/AppFooter.vue';
import AppNavbar from '@/components/AppNavbar.vue';

withDefaults(defineProps<{ backgroundClass?: string }>(), {
    backgroundClass: 'bg-gray-100',
});
</script>

<template>
    <div
        class="flex min-h-screen flex-col overflow-x-clip"
        :class="backgroundClass"
    >
        <AppNavbar />
        <main class="flow-root grow pt-6 pb-16 md:pt-14 lg:pt-0 lg:pb-24">
            <slot />
        </main>
        <AppFooter />
    </div>
</template>
