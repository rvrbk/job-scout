<script setup lang="ts">
withDefaults(defineProps<{ before?: string; after?: string }>(), {
    before: 'a',
    after: 'platform',
});
</script>

<template>
    <a
        href="https://verbeek.ug/"
        target="_blank"
        rel="noopener noreferrer"
        class="text-sm text-muted-foreground transition-colors hover:text-foreground"
    >
        {{ before }} verbeek<span class="text-orange-500">.</span>ug {{ after }}
    </a>
</template>
