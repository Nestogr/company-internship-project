import { usePage } from '@inertiajs/vue3';

/** The text for a key of `lang/{locale}.json`, like Laravel's `__()`. */
export function t(
    key: string,
    replacements: Record<string, string | number> = {},
): string {
    let text = usePage().props.translations[key] ?? key;

    for (const [name, value] of Object.entries(replacements)) {
        text = text.replaceAll(`:${name}`, () => String(value));
    }

    return text;
}
