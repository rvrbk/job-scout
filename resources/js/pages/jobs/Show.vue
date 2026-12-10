<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Bookmark, ExternalLink, Trash2 } from '@lucide/vue';
import GeneratedDocumentController from '@/actions/App/Http/Controllers/GeneratedDocumentController';
import JobPostingController from '@/actions/App/Http/Controllers/JobPostingController';
import JobSearchController from '@/actions/App/Http/Controllers/JobSearchController';
import DocumentStatusBadge from '@/components/DocumentStatusBadge.vue';
import Heading from '@/components/Heading.vue';
import DraftDocumentForm from '@/components/documents/DraftDocumentForm.vue';
import { show as showDocument } from '@/routes/documents';
import { index } from '@/routes/jobs';
import type {
    DocumentSummary,
    JobPosting,
    Option,
    PersonalTouchOption,
    StyleOption,
    ToneOption,
} from '@/types';

defineProps<{
    posting: JobPosting;
    documents: DocumentSummary[];
    documentTypes: Option[];
    documentStyles: StyleOption[];
    documentFonts: StyleOption[];
    documentTones: ToneOption[];
    defaultStyle: string;
    defaultFont: string;
    preferredTone: string | null;
    documentLanguages: Option[];
    personalTouches: PersonalTouchOption[];
    defaultPersonalTouch: string;
    defaultLanguage: string;
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Jobs', href: index() }],
    },
});

const confirmDelete = () =>
    window.confirm('Remove this job and every draft made for it?');

const confirmDeleteDocument = () =>
    window.confirm('Delete this draft? This cannot be undone.');
</script>

<template>
    <Head :title="posting.title" />

    <div class="grid flex-1 gap-8 p-4 lg:grid-cols-[1.4fr_1fr]">
        <section class="space-y-4">
            <div class="flex items-start justify-between gap-4">
                <Heading
                    :title="posting.title"
                    :description="posting.company ?? undefined"
                />
                <div class="flex items-center gap-1">
                    <a
                        v-if="posting.source_url"
                        :href="posting.source_url"
                        target="_blank"
                        rel="noopener"
                        class="p-2 text-muted-foreground hover:text-foreground"
                        title="Open posting"
                        ><ExternalLink class="size-4"
                    /></a>
                    <Link
                        :href="JobSearchController.save(posting.id)"
                        as="button"
                        preserve-scroll
                        class="p-2 hover:text-foreground"
                        :class="
                            posting.saved
                                ? 'text-primary'
                                : 'text-muted-foreground'
                        "
                        :title="
                            posting.saved ? 'Remove from saved' : 'Save job'
                        "
                        ><Bookmark
                            class="size-4"
                            :class="{ 'fill-current': posting.saved }"
                    /></Link>
                    <Link
                        :href="JobPostingController.destroy(posting.id)"
                        as="button"
                        class="p-2 text-muted-foreground hover:text-destructive"
                        title="Remove job"
                        :on-before="confirmDelete"
                        ><Trash2 class="size-4"
                    /></Link>
                </div>
            </div>
            <div
                class="rounded-xl border p-4 text-sm leading-relaxed whitespace-pre-line"
            >
                {{ posting.description }}
            </div>
        </section>

        <section class="space-y-6">
            <div class="space-y-3">
                <Heading
                    variant="small"
                    title="Draft a document"
                    description="Written only from confirmed facts in your ledger, then checked sentence by sentence."
                />
                <DraftDocumentForm
                    :action="GeneratedDocumentController.store.form(posting.id)"
                    :document-types="documentTypes"
                    :document-styles="documentStyles"
                    :document-fonts="documentFonts"
                    :document-tones="documentTones"
                    :default-style="defaultStyle"
                    :default-font="defaultFont"
                    :preferred-tone="preferredTone"
                    :document-languages="documentLanguages"
                    :default-language="defaultLanguage"
                    :personal-touches="personalTouches"
                    :default-personal-touch="defaultPersonalTouch"
                />
            </div>

            <div class="space-y-3">
                <Heading variant="small" title="Drafts" />
                <p
                    v-if="documents.length === 0"
                    class="text-sm text-muted-foreground"
                >
                    Nothing drafted yet.
                </p>
                <ul class="divide-y rounded-xl border">
                    <li
                        v-for="document in documents"
                        :key="document.id"
                        class="flex items-center hover:bg-muted/50"
                    >
                        <Link
                            :href="showDocument(document.id)"
                            class="flex flex-1 items-center justify-between gap-4 p-3"
                        >
                            <div>
                                <p class="font-medium">
                                    {{ document.type_label }}
                                </p>
                                <p class="text-xs text-muted-foreground">
                                    {{ document.created_at }} ·
                                    {{ document.style_label }} style ·
                                    {{ document.tone_label }} tone ·
                                    {{ document.language_label }}
                                </p>
                            </div>
                            <DocumentStatusBadge :status="document.status" />
                        </Link>
                        <Link
                            :href="
                                GeneratedDocumentController.destroy(document.id)
                            "
                            as="button"
                            class="p-3 text-muted-foreground hover:text-destructive"
                            title="Delete draft"
                            :on-before="confirmDeleteDocument"
                            ><Trash2 class="size-4"
                        /></Link>
                    </li>
                </ul>
            </div>
        </section>
    </div>
</template>
