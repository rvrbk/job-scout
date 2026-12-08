<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import JobAdExample from '@/components/landing/JobAdExample.vue';
import LanguageDropdown from '@/components/landing/LanguageDropdown.vue';
import LandingFooter from '@/components/landing/LandingFooter.vue';
import type { Language, Links, Ui } from '@/components/landing/types';
import { Button } from '@/components/ui/button';
import { login, register } from '@/routes';

defineProps<{
    page: {
        slug: string;
        title: string;
        heading: string;
        description: string;
        intro: string;
        numbered: boolean;
        sections: { heading: string; body: string }[];
        example?: InstanceType<typeof JobAdExample>['$props']['example'];
        cta?: { heading: string; body: string };
    };
    ui: Ui;
    links: Links;
    languages: Language[];
}>();
</script>

<template>
    <Head :title="page.title" />

    <div class="flex min-h-screen flex-col bg-background text-foreground">
        <header class="mx-auto flex w-full max-w-5xl items-center justify-between gap-2 p-4 sm:p-6">
            <Link :href="links.home" class="flex items-center gap-2.5">
                <div class="flex size-8 items-center justify-center rounded-md bg-primary text-primary-foreground">
                    <AppLogoIcon class="size-5" />
                </div>
                <span class="font-display text-lg font-bold tracking-tight whitespace-nowrap max-[430px]:sr-only">Job Scout</span>
            </Link>
            <nav class="flex items-center gap-2">
                <LanguageDropdown :languages="languages" :label="ui.language" />
                <Button as-child variant="ghost">
                    <Link :href="login()">{{ ui.login }}</Link>
                </Button>
                <Button as-child>
                    <Link :href="register()">{{ ui.register }}</Link>
                </Button>
            </nav>
        </header>

        <main class="mx-auto flex w-full max-w-3xl flex-1 flex-col gap-8 px-6 py-12">
            <div class="space-y-3">
                <h1 class="text-4xl leading-tight font-bold tracking-tight">{{ page.heading }}</h1>
                <p class="text-lg text-muted-foreground">{{ page.intro }}</p>
            </div>

            <component :is="page.numbered ? 'ol' : 'ul'" class="space-y-4">
                <li v-for="(section, index) in page.sections" :key="section.heading" class="space-y-2 rounded-xl border bg-card p-5">
                    <h2 class="text-lg font-bold">
                        <span v-if="page.numbered" class="mr-2 text-primary">{{ index + 1 }}.</span>{{ section.heading }}
                    </h2>
                    <p class="break-words text-muted-foreground">{{ section.body }}</p>
                </li>
            </component>

            <JobAdExample v-if="page.example" :example="page.example" />

            <section class="flex flex-col items-start gap-4 rounded-2xl border bg-card p-8">
                <h2 class="text-2xl font-bold tracking-tight">{{ page.cta?.heading ?? ui.closing }}</h2>
                <p v-if="page.cta" class="text-muted-foreground">{{ page.cta.body }}</p>
                <Button as-child size="lg">
                    <Link :href="register()">{{ ui.register }}</Link>
                </Button>
            </section>
        </main>

        <LandingFooter :ui="ui" :links="links" :languages="languages" />
    </div>
</template>
