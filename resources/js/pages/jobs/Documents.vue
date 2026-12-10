<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Trash2 } from '@lucide/vue';
import GeneratedDocumentController from '@/actions/App/Http/Controllers/GeneratedDocumentController';
import DocumentStatusBadge from '@/components/DocumentStatusBadge.vue';
import DraftDocumentForm from '@/components/documents/DraftDocumentForm.vue';
import Heading from '@/components/Heading.vue';
import { show as showDocument } from '@/routes/documents';
import { documents } from '@/routes/jobs';
import type {
    DocumentSummary,
    Option,
    PersonalTouchOption,
    StyleOption,
    ToneOption,
} from '@/types';

defineProps<{
    generalDocuments: DocumentSummary[];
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

const confirmDeleteDocument = () =>
    window.confirm('Delete this draft? This cannot be undone.');

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Jobs', href: documents() }],
    },
});
</script>

<template>
    <Head title="Draft general documents" />

    <section class="max-w-2xl space-y-4">
        <Heading
            title="Draft general documents"
            description="A general CV or cover letter written from your ledger alone, to adapt later."
        />
        <DraftDocumentForm
            :action="GeneratedDocumentController.storeGeneral.form()"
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
        <ul v-if="generalDocuments.length" class="divide-y rounded-xl border">
            <li
                v-for="document in generalDocuments"
                :key="document.id"
                class="flex items-center hover:bg-muted/50"
            >
                <Link
                    :href="showDocument(document.id)"
                    class="flex flex-1 items-center justify-between gap-4 p-3"
                >
                    <div>
                        <p class="font-medium">
                            General {{ document.type_label }}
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
                    :href="GeneratedDocumentController.destroy(document.id)"
                    as="button"
                    class="p-3 text-muted-foreground hover:text-destructive"
                    title="Delete draft"
                    :on-before="confirmDeleteDocument"
                    ><Trash2 class="size-4"
                /></Link>
            </li>
        </ul>
    </section>
</template>
