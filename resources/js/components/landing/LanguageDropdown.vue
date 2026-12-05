<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { Check, ChevronDown, Globe } from '@lucide/vue';
import { onClickOutside, onKeyStroke } from '@vueuse/core';
import { ref } from 'vue';
import type { Language } from './types';

defineProps<{ languages: Language[]; label: string }>();

const page = usePage();
const menu = ref<HTMLDetailsElement | null>(null);

const close = () => menu.value?.removeAttribute('open');

onClickOutside(menu, close);
onKeyStroke('Escape', close);
</script>

<template>
    <details ref="menu" class="relative">
        <summary
            class="flex h-9 cursor-pointer list-none items-center gap-1 rounded-md px-2 text-sm font-medium uppercase hover:bg-accent focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none [&::-webkit-details-marker]:hidden"
            :aria-label="`${label}: ${String(page.props.locale).toUpperCase()}`"
        >
            <Globe class="size-4" aria-hidden="true" />
            {{ page.props.locale }}
            <ChevronDown class="size-3" aria-hidden="true" />
        </summary>
        <ul class="absolute left-0 z-20 sm:right-0 sm:left-auto mt-1 min-w-40 rounded-md border bg-card p-1 shadow-md">
            <li v-for="language in languages" :key="language.code">
                <!-- A plain link: switching language reloads the page, with its own meta tags and <html lang>. -->
                <a
                    :href="language.href"
                    :hreflang="language.code"
                    :lang="language.code"
                    :aria-current="language.code === page.props.locale ? 'true' : undefined"
                    class="flex items-center justify-between gap-3 rounded-sm px-3 py-2 text-sm hover:bg-accent aria-current:font-semibold"
                >
                    {{ language.label }}
                    <Check v-if="language.code === page.props.locale" class="size-4 text-primary" aria-hidden="true" />
                </a>
            </li>
        </ul>
    </details>
</template>
