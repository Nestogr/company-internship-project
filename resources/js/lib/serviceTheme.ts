import {
    AcademicCapIcon,
    ArchiveBoxIcon,
    BanknotesIcon,
    BookOpenIcon,
    CalendarDaysIcon,
    ChartBarIcon,
    ChatBubbleLeftIcon,
    ChatBubbleLeftRightIcon,
    ComputerDesktopIcon,
    CubeIcon,
    DevicePhoneMobileIcon,
    EyeIcon,
    LifebuoyIcon,
    MegaphoneIcon,
    PaintBrushIcon,
    PencilIcon,
    PhotoIcon,
    PlayIcon,
    QuestionMarkCircleIcon,
    ShoppingBagIcon,
    SwatchIcon,
    TrophyIcon,
    WindowIcon,
} from '@heroicons/vue/24/outline';
import type { Component } from 'vue';

type ServiceTheme = {
    background: string;
    text: string;
    overlay: string;
    gradient: string;
};

const themes: Record<string, ServiceTheme> = {
    'software-development': {
        background: 'bg-yellow-400',
        text: 'text-yellow-500',
        overlay: 'bg-yellow-400/65',
        gradient: 'from-yellow-300 to-yellow-500',
    },
    'graphic-design': {
        background: 'bg-blue-400',
        text: 'text-blue-500',
        overlay: 'bg-sky-500/65',
        gradient: 'from-indigo-500 to-blue-500',
    },
    'sports-technology': {
        background: 'bg-indigo-500',
        text: 'text-indigo-500',
        overlay: 'bg-indigo-500/65',
        gradient: 'from-red-500 to-yellow-400',
    },
    'audiovisual-production': {
        background: 'bg-pink-600',
        text: 'text-pink-600',
        overlay: 'bg-pink-600/65',
        gradient: 'from-indigo-500 to-red-500',
    },
    'social-media': {
        background: 'bg-orange-500',
        text: 'text-orange-500',
        overlay: 'bg-orange-500/65',
        gradient: 'from-green-500 to-blue-500',
    },
    consulting: {
        background: 'bg-lime-500',
        text: 'text-lime-600',
        overlay: 'bg-lime-500/65',
        gradient: 'from-yellow-400 to-lime-400',
    },
};

export function serviceTheme(slug: string): ServiceTheme {
    return themes[slug] ?? themes['software-development'];
}

// Icons of the services and of their sub-services.
const icons: Record<string, Component> = {
    'software-development': ComputerDesktopIcon,
    'graphic-design': PencilIcon,
    'sports-technology': TrophyIcon,
    'audiovisual-production': PlayIcon,
    'social-media': ChatBubbleLeftIcon,
    consulting: ChartBarIcon,
    websites: WindowIcon,
    'e-commerce': ShoppingBagIcon,
    'mobile-apps': DevicePhoneMobileIcon,
    'web-apps': ComputerDesktopIcon,
    posters: PhotoIcon,
    'web-design': PaintBrushIcon,
    editorial: BookOpenIcon,
    branding: SwatchIcon,
    'event-organisation': CalendarDaysIcon,
    'event-support': LifebuoyIcon,
    'traditional-animation': PencilIcon,
    '3d-animation': CubeIcon,
    'digital-editing': ArchiveBoxIcon,
    'virtual-reality': EyeIcon,
    'marketing-plan': MegaphoneIcon,
    'social-management': ChatBubbleLeftRightIcon,
    training: AcademicCapIcon,
    advisory: QuestionMarkCircleIcon,
    'grant-management': BanknotesIcon,
};

export function serviceIcon(slug: string): Component {
    return icons[slug] ?? ComputerDesktopIcon;
}
