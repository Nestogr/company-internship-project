<script setup lang="ts">
import { t } from '@/lib/translate';
import {
    Bars3Icon,
    MinusIcon,
    PlusIcon,
    XMarkIcon,
} from '@heroicons/vue/24/outline';
import { Link, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { about, careers, contact, home } from '@/routes';
import { update as updateLocale } from '@/routes/locale';
import { index as projectsIndex } from '@/routes/projects';
import { show as showService } from '@/routes/services';

const page = usePage();
const isMenuOpen = ref(false);
const isServicesOpen = ref(false);

function closeMenu(): void {
    isMenuOpen.value = false;
    isServicesOpen.value = false;
}

// Also covers the link to the current page, which does not change the URL.
function closeOnLinkClick(event: MouseEvent): void {
    if ((event.target as HTMLElement).closest('a')) {
        closeMenu();
    }
}

watch(() => page.url, closeMenu);

const linkClasses =
    'mt-3.5 block rounded-xl bg-gray-200 px-5 py-1 font-bold hover:bg-blue-200';
</script>

<template>
    <nav
        class="pointer-events-none fixed top-0 z-40 flex w-full flex-wrap items-center justify-between p-5 *:pointer-events-auto lg:pointer-events-auto lg:static"
        :aria-label="t('nav.label')"
    >
        <Link :href="home()">
            <img
                class="size-10 md:mt-8 md:ml-12 md:size-12"
                src="/images/brand/mark.svg"
                :alt="t('nav.home', { name: page.props.name })"
            />
        </Link>

        <div class="flex items-center">
            <div
                class="mr-8 flex gap-1"
                role="group"
                :aria-label="t('nav.language')"
            >
                <a
                    v-for="language in page.props.locales"
                    :key="language"
                    :href="updateLocale(language).url"
                    :lang="language"
                    :aria-current="page.props.locale === language"
                    class="h-5 w-10 rounded-sm text-center leading-5 font-bold uppercase"
                    :class="
                        page.props.locale === language
                            ? 'bg-white text-blue-600'
                            : 'bg-black/50 text-white'
                    "
                >
                    {{ language }}
                </a>
            </div>
            <button
                type="button"
                class="rounded-md bg-white/80 p-1"
                :aria-expanded="isMenuOpen"
                :aria-label="t('nav.menu')"
                @click="isMenuOpen = !isMenuOpen"
            >
                <component
                    :is="isMenuOpen ? XMarkIcon : Bars3Icon"
                    class="size-7"
                    aria-hidden="true"
                />
            </button>
        </div>

        <div class="relative w-full">
            <Transition name="fade">
                <div
                    v-if="isMenuOpen"
                    @click="closeOnLinkClick"
                    class="absolute right-0 z-10 mt-2 max-h-[calc(100dvh-7rem)] w-3/4 overflow-y-auto rounded-3xl bg-gray-400/30 p-5 text-base text-black backdrop-blur-lg sm:w-2/4 lg:w-1/4"
                >
                    <button
                        type="button"
                        class="flex w-full items-center justify-between rounded-xl bg-gray-200 px-5 py-1 font-bold hover:bg-blue-200"
                        :aria-expanded="isServicesOpen"
                        @click="isServicesOpen = !isServicesOpen"
                    >
                        {{ t('nav.services') }}
                        <component
                            :is="isServicesOpen ? MinusIcon : PlusIcon"
                            class="size-5"
                            aria-hidden="true"
                        />
                    </button>
                    <Transition name="fade">
                        <ul v-if="isServicesOpen" class="ml-2 text-base">
                            <li
                                v-for="service in page.props.serviceLinks"
                                :key="service.slug"
                            >
                                <Link
                                    :href="showService(service.slug)"
                                    class="mt-3 block rounded-xl bg-gray-200 px-5 py-1 hover:bg-blue-200"
                                >
                                    {{ t(service.name) }}
                                </Link>
                            </li>
                        </ul>
                    </Transition>
                    <Link :href="about()" :class="linkClasses">
                        {{ t('nav.about') }}
                    </Link>
                    <Link :href="careers()" :class="linkClasses">
                        {{ t('nav.careers') }}
                    </Link>
                    <Link :href="projectsIndex()" :class="linkClasses">
                        {{ t('nav.projects') }}
                    </Link>
                    <Link :href="contact()" :class="linkClasses">
                        {{ t('nav.contact') }}
                    </Link>
                </div>
            </Transition>
        </div>
    </nav>
</template>
