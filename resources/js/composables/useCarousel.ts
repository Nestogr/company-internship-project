import { useSwipe } from '@vueuse/core';
import { computed, ref, useTemplateRef } from 'vue';

export function useCarousel(length: () => number, swipeRefName: string) {
    const index = ref(0);
    const direction = ref<'next' | 'previous'>('next');
    const swipeTarget = useTemplateRef<HTMLElement>(swipeRefName);

    function goTo(target: number): void {
        direction.value = target >= index.value ? 'next' : 'previous';
        index.value = target;
    }

    function next(): void {
        direction.value = 'next';
        index.value = (index.value + 1) % length();
    }

    function previous(): void {
        direction.value = 'previous';
        index.value = (index.value - 1 + length()) % length();
    }

    useSwipe(swipeTarget, {
        onSwipeEnd: (_event, swipe) => {
            if (swipe === 'left') {
                next();
            } else if (swipe === 'right') {
                previous();
            }
        },
    });

    const transitionName = computed(() => `slide-${direction.value}`);

    return { index, transitionName, goTo, next, previous };
}
