<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import PlatformCredit from '@/components/PlatformCredit.vue';
import type { Language, Links, Ui } from './types';

defineProps<{ ui: Ui; links: Links; languages: Language[] }>();

const page = usePage();
</script>

<template>
    <footer class="mx-auto flex w-full max-w-5xl flex-wrap items-center justify-between gap-4 p-6">
        <nav class="flex flex-wrap gap-4 text-sm text-muted-foreground">
            <Link :href="links['cv-from-job-ad']" class="hover:text-foreground">{{ ui.guide }}</Link>
            <Link :href="links['how-it-works']" class="hover:text-foreground">{{ ui.how_it_works }}</Link>
            <Link :href="links.features" class="hover:text-foreground">{{ ui.features }}</Link>
            <Link :href="links.faq" class="hover:text-foreground">{{ ui.faq }}</Link>
            <Link :href="links['connect-claude']" class="hover:text-foreground">{{ ui.connect }}</Link>
            <Link :href="links.privacy" class="hover:text-foreground">{{ ui.privacy }}</Link>
        </nav>
        <!-- Plain links: switching language reloads the page, with its own meta tags and <html lang>. -->
        <nav class="flex gap-3 text-sm text-muted-foreground" :aria-label="ui.language">
            <a
                v-for="language in languages"
                :key="language.code"
                :href="language.href"
                :hreflang="language.code"
                :lang="language.code"
                :aria-current="language.code === page.props.locale ? 'true' : undefined"
                class="hover:text-foreground aria-current:font-semibold aria-current:text-foreground"
                >{{ language.label }}</a
            >
        </nav>
        <PlatformCredit :before="ui.credit_before" :after="ui.credit_after" />
    </footer>
</template>
