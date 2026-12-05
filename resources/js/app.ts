import { createInertiaApp, router } from '@inertiajs/vue3';
import { initializeTheme } from '@/composables/useAppearance';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import JobsLayout from '@/layouts/jobs/Layout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { initializeFlashToast } from '@/lib/flashToast';

const appName = import.meta.env.VITE_APP_NAME || 'Job Scout';

void createInertiaApp({
    title: (title) => (title ? (title.includes(appName) ? title : `${title} - ${appName}`) : appName),
    layout: (name) => {
        switch (true) {
            case name === 'Welcome':
            case name === 'PublicPage':
                return null;
            case name.startsWith('auth/'):
                return AuthLayout;
            case name.startsWith('settings/'):
                return [AppLayout, SettingsLayout];
            case ['jobs/Index', 'jobs/Saved', 'jobs/Add', 'jobs/Documents'].includes(name):
                return [AppLayout, JobsLayout];
            default:
                return AppLayout;
        }
    },
    withApp: (app) => {
        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
    },
    progress: {
        color: '#4B5563',
    },
});

// This will set light / dark mode on page load...
initializeTheme();

// This will listen for flash toast data from the server...
initializeFlashToast();

// The public pages come in several languages: keep <html lang> right across Inertia visits...
router.on('navigate', (event) => {
    const locale = String(event.detail.page.props.locale ?? 'en');
    document.documentElement.lang = locale;
    window.setCookieConsentLanguage?.(locale);
});

// Inertia navigates without full page loads, so send each visit as a GA page view...
router.on('navigate', (event) => {
    if (typeof window.gtag !== 'function') {
        return;
    }

    window.gtag('event', 'page_view', {
        page_path: event.detail.page.url,
        page_title: document.title,
    });
});
