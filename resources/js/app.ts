import { createInertiaApp } from '@inertiajs/vue3';
import SiteLayout from '@/layouts/SiteLayout.vue';

const appName = import.meta.env.VITE_APP_NAME || 'Laravue Studio';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: () => SiteLayout,
    progress: {
        color: '#4B5563',
    },
});
