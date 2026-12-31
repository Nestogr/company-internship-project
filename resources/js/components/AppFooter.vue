<script setup lang="ts">
import { t } from '@/lib/translate';
import { PlusIcon, XMarkIcon } from '@heroicons/vue/24/outline';
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { project as contactProject } from '@/routes/contact';
import { about, careers, contact } from '@/routes';
import { index as servicesIndex } from '@/routes/services';

type FooterLink = { label: string; href?: string };

const page = usePage();
const openSection = ref<string | null>(null);

const sections = computed<{ title: string; links: FooterLink[] }[]>(() => [
    {
        title: t('footer.company'),
        links: [
            { label: t('footer.about'), href: about().url },
            { label: t('nav.contact'), href: contact().url },
        ],
    },
    {
        title: t('footer.legal'),
        links: [
            { label: t('footer.privacy') },
            { label: t('footer.cookies') },
            { label: t('footer.notice') },
        ],
    },
    {
        title: t('footer.visitors'),
        links: [
            { label: t('footer.services'), href: servicesIndex().url },
            {
                label: t('footer.quote'),
                href: contactProject().url,
            },
            { label: t('nav.careers'), href: careers().url },
        ],
    },
]);

function toggle(title: string): void {
    openSection.value = openSection.value === title ? null : title;
}
</script>

<template>
    <footer class="relative p-7">
        <div class="lg:flex lg:justify-evenly lg:gap-6">
            <div class="hidden lg:block">
                <img src="/images/brand/mark.svg" alt="" class="size-16" />
                <p class="mt-5 font-bold">© 2021</p>
            </div>

            <div v-for="section in sections" :key="section.title">
                <h2 class="hidden font-bold lg:block">{{ section.title }}</h2>
                <button
                    type="button"
                    class="flex w-full justify-between border-b-2 border-black py-1 text-left lg:hidden"
                    :aria-expanded="openSection === section.title"
                    @click="toggle(section.title)"
                >
                    {{ section.title }}
                    <component
                        :is="
                            openSection === section.title ? XMarkIcon : PlusIcon
                        "
                        class="size-5"
                        aria-hidden="true"
                    />
                </button>
                <ul
                    class="ml-2.5 lg:ml-0 lg:block"
                    :class="openSection === section.title ? 'block' : 'hidden'"
                >
                    <li v-for="link in section.links" :key="link.label">
                        <Link v-if="link.href" :href="link.href">
                            {{ link.label }}
                        </Link>
                        <span v-else>{{ link.label }}</span>
                    </li>
                </ul>
            </div>

            <div
                class="mt-6 flex items-center justify-between lg:mt-0 lg:block"
            >
                <h2 class="font-bold lg:mb-5">{{ t('footer.follow') }}</h2>
                <div class="flex gap-3">
                    <img src="/images/footer/facebook.svg" alt="Facebook" />
                    <img src="/images/footer/twitter.svg" alt="Twitter" />
                    <img src="/images/footer/linkedin.svg" alt="LinkedIn" />
                </div>
            </div>
        </div>
        <p class="mt-7 text-xs lg:hidden">
            {{ page.props.name }} © 2021. {{ t('footer.rights') }}
        </p>
    </footer>
</template>
