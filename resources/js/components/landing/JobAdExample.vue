<script setup lang="ts">
import { AlertTriangle, Check } from '@lucide/vue';

defineProps<{
    example: {
        heading: string;
        intro: string;
        ad_label: string;
        ad: string[];
        facts_label: string;
        facts: string[];
        lines_label: string;
        supported_label: string;
        flagged_label: string;
        lines: { text: string; supported: boolean; note: string }[];
        outcome: string;
    };
}>();
</script>

<template>
    <section class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-2xl font-bold tracking-tight">{{ example.heading }}</h2>
            <p class="text-muted-foreground">{{ example.intro }}</p>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <div class="space-y-2 rounded-xl border bg-card p-5">
                <h3 class="font-bold">{{ example.ad_label }}</h3>
                <ul class="list-disc space-y-1 pl-5 text-sm text-muted-foreground">
                    <li v-for="requirement in example.ad" :key="requirement">{{ requirement }}</li>
                </ul>
            </div>
            <div class="space-y-2 rounded-xl border bg-card p-5">
                <h3 class="font-bold">{{ example.facts_label }}</h3>
                <ul class="list-disc space-y-1 pl-5 text-sm text-muted-foreground">
                    <li v-for="fact in example.facts" :key="fact">{{ fact }}</li>
                </ul>
            </div>
        </div>

        <h3 class="font-bold">{{ example.lines_label }}</h3>
        <ul class="space-y-2">
            <li
                v-for="line in example.lines"
                :key="line.text"
                class="flex items-start gap-2 rounded-lg border p-3 text-sm"
                :class="line.supported ? 'bg-card' : 'border-destructive/40 bg-destructive/5'"
            >
                <Check v-if="line.supported" class="mt-0.5 size-4 shrink-0 text-primary" aria-hidden="true" />
                <AlertTriangle v-else class="mt-0.5 size-4 shrink-0 text-destructive" aria-hidden="true" />
                <div>
                    <p>{{ line.text }}</p>
                    <p class="mt-1 text-xs" :class="line.supported ? 'text-muted-foreground' : 'text-destructive'">
                        {{ line.supported ? example.supported_label : example.flagged_label }}: {{ line.note }}
                    </p>
                </div>
            </li>
        </ul>
        <p class="text-muted-foreground">{{ example.outcome }}</p>
    </section>
</template>
