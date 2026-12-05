<script setup lang="ts">
import { Head, Link } from "@inertiajs/vue3";
import LandingDemo from "@/components/LandingDemo.vue";
import AppLogoIcon from "@/components/AppLogoIcon.vue";
import LanguageDropdown from "@/components/landing/LanguageDropdown.vue";
import LandingFooter from "@/components/landing/LandingFooter.vue";
import type { Language, Links, Ui } from "@/components/landing/types";
import { Button } from "@/components/ui/button";
import { dashboard, login, register } from "@/routes";

type Item = { title: string; description: string };

defineProps<{
    copy: {
        seo: { title: string };
        ui: Ui;
        home: {
            headline: string;
            headline_accent: string;
            lead: string;
            body: string;
            guide_link: string;
            demo_heading: string;
            demo_lead: string;
            points: Item[];
        };
        steps: Item[];
        faqs: { question: string; answer: string }[];
        demo: InstanceType<typeof LandingDemo>["$props"]["copy"];
    };
    links: Links;
    languages: Language[];
}>();
</script>

<template>
    <Head :title="copy.seo.title" />

    <div class="flex min-h-screen flex-col bg-background text-foreground">
        <header
            class="mx-auto flex w-full max-w-5xl items-center justify-between gap-2 p-4 sm:p-6"
        >
            <div class="flex items-center gap-2.5">
                <div
                    class="flex size-8 items-center justify-center rounded-md bg-primary text-primary-foreground"
                >
                    <AppLogoIcon class="size-5" />
                </div>
                <span class="font-display text-lg font-bold tracking-tight whitespace-nowrap max-[430px]:sr-only"
                    >Job Scout</span
                >
            </div>
            <nav class="flex items-center gap-2">
                <LanguageDropdown :languages="languages" :label="copy.ui.language" />
                <Button v-if="$page.props.auth.user" as-child>
                    <Link :href="dashboard()">{{ copy.ui.dashboard }}</Link>
                </Button>
                <template v-else>
                    <Button as-child variant="ghost">
                        <Link :href="login()">{{ copy.ui.login }}</Link>
                    </Button>
                    <Button as-child>
                        <Link :href="register()">{{ copy.ui.register }}</Link>
                    </Button>
                </template>
            </nav>
        </header>

        <main
            class="mx-auto flex w-full max-w-5xl flex-1 flex-col gap-16 px-6 py-12"
        >
            <section class="max-w-2xl space-y-5">
                <h1
                    class="text-4xl leading-tight font-bold tracking-tight sm:text-5xl"
                >
                    {{ copy.home.headline }}
                    <span class="text-primary">{{ copy.home.headline_accent }}</span>
                </h1>
                <p class="text-lg text-muted-foreground">{{ copy.home.lead }}</p>
                <p class="text-muted-foreground">{{ copy.home.body }}</p>
                <p>
                    <Link :href="links['cv-from-job-ad']" class="font-medium text-primary underline-offset-4 hover:underline">{{ copy.home.guide_link }}</Link>
                </p>
                <div
                    v-if="!$page.props.auth.user"
                    class="flex flex-wrap gap-3 pt-2"
                >
                    <Button as-child size="lg">
                        <Link :href="register()">{{ copy.ui.register }}</Link>
                    </Button>
                    <Button as-child size="lg" variant="outline">
                        <Link :href="login()">{{ copy.ui.login }}</Link>
                    </Button>
                </div>
            </section>

            <ul class="grid gap-4 md:grid-cols-3">
                <li
                    v-for="(point, index) in copy.home.points"
                    :key="point.title"
                    class="reveal space-y-2 rounded-xl border bg-card p-5"
                    :style="{ '--i': index }"
                >
                    <h2 class="text-lg font-bold">{{ point.title }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {{ point.description }}
                    </p>
                </li>
            </ul>

            <section aria-labelledby="demo-heading" class="reveal space-y-5">
                <div class="max-w-2xl space-y-2">
                    <h2
                        id="demo-heading"
                        class="text-2xl font-bold tracking-tight sm:text-3xl"
                    >
                        {{ copy.home.demo_heading }}
                    </h2>
                    <p class="text-muted-foreground">{{ copy.home.demo_lead }}</p>
                </div>
                <LandingDemo :copy="copy.demo" />
            </section>

            <section aria-labelledby="how-it-works" class="space-y-5">
                <h2
                    id="how-it-works"
                    class="text-2xl font-bold tracking-tight sm:text-3xl"
                >
                    {{ copy.ui.how_it_works }}
                </h2>
                <ol class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                    <li
                        v-for="(step, index) in copy.steps"
                        :key="step.title"
                        class="reveal space-y-2 rounded-xl border bg-card p-5"
                        :style="{ '--i': index }"
                    >
                        <span
                            class="flex size-8 items-center justify-center rounded-full bg-primary text-sm font-bold text-primary-foreground"
                            >{{ index + 1 }}</span
                        >
                        <h3 class="font-bold">{{ step.title }}</h3>
                        <p class="text-sm text-muted-foreground">
                            {{ step.description }}
                        </p>
                    </li>
                </ol>
            </section>

            <section aria-labelledby="faq-heading" class="space-y-5">
                <h2
                    id="faq-heading"
                    class="text-2xl font-bold tracking-tight sm:text-3xl"
                >
                    {{ copy.ui.questions }}
                </h2>
                <div class="divide-y rounded-xl border bg-card">
                    <details
                        v-for="faq in copy.faqs"
                        :key="faq.question"
                        class="group p-5"
                    >
                        <summary
                            class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold"
                        >
                            {{ faq.question }}
                            <span
                                class="text-muted-foreground transition-transform group-open:rotate-45"
                                aria-hidden="true"
                                >+</span
                            >
                        </summary>
                        <p class="mt-2 text-sm text-muted-foreground">
                            {{ faq.answer }}
                        </p>
                    </details>
                </div>
            </section>

            <section
                v-if="!$page.props.auth.user"
                class="reveal flex flex-col items-start gap-4 rounded-2xl border bg-card p-8"
            >
                <h2 class="text-2xl font-bold tracking-tight">
                    {{ copy.ui.closing }}
                </h2>
                <div class="flex flex-wrap gap-3">
                    <Button as-child size="lg">
                        <Link :href="register()">{{ copy.ui.register }}</Link>
                    </Button>
                </div>
            </section>
        </main>

        <LandingFooter :ui="copy.ui" :links="links" :languages="languages" />
    </div>
</template>

<style scoped>
.reveal {
    animation: reveal 0.7s ease-out backwards;
    animation-delay: calc(var(--i, 0) * 90ms);
}

@supports (animation-timeline: view()) {
    .reveal {
        animation: reveal linear both;
        animation-timeline: view();
        animation-range: entry 0% entry 35%;
        animation-delay: 0s;
    }
}

@keyframes reveal {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
}

@media (prefers-reduced-motion: reduce) {
    .reveal {
        animation: none;
    }
}
</style>
