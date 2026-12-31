<script setup lang="ts">
defineProps<{ open: boolean }>();
</script>

<template>
    <!-- A grid row can animate from 0fr to 1fr, which an automatic height cannot. -->
    <div
        class="grid transition-all duration-500 ease-in-out motion-reduce:transition-none"
        :class="
            open
                ? 'grid-rows-[1fr] opacity-100'
                : 'invisible grid-rows-[0fr] opacity-0'
        "
    >
        <div class="overflow-hidden">
            <slot />
        </div>
    </div>
</template>
