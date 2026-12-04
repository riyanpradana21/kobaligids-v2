import { usePage } from '@inertiajs/react';

export function useT() {
    const { translations = {}, locale = 'en', supported_locales = [] } = usePage().props;

    const t = (key, fallback = null) => {
        if (Object.prototype.hasOwnProperty.call(translations, key)) {
            return translations[key];
        }
        return fallback ?? key;
    };

    return { t, locale, supported_locales };
}
