export type Option = {
    value: string;
    label: string;
};

export type StyleOption = Option & { description: string };

export type ToneOption = StyleOption;

export type PersonalTouchOption = StyleOption;

export type LedgerType = Option & { personal: boolean };

/** A stretch of the timeline no job, sabbatical or study explains. Months are YYYY-MM. */
export type LedgerGap = { from: string; to: string; months: number };

/** Values to start the entry form with. */
export type LedgerEntryDefaults = {
    type?: string;
    title?: string;
    started_on?: string;
    ended_on?: string;
};

export type LedgerImport = {
    running: boolean;
    /** What is being processed while running: an uploaded CV or a typed note. */
    source: 'cv' | 'note' | null;
    result:
        | { entries: number; facts: number; error?: never }
        | { error: string; entries?: never; facts?: never }
        | null;
};

export type LedgerFact = {
    id: number;
    statement: string;
    evidence_url: string | null;
    confirmed: boolean;
};

export type LedgerEntry = {
    id: number;
    type: string;
    title: string;
    organization: string | null;
    location: string | null;
    started_on: string | null;
    ended_on: string | null;
    period: string | null;
    skills: string[];
    evidence_url: string | null;
    confirmed: boolean;
    facts: LedgerFact[];
};

export type JobPostingSummary = {
    id: number;
    title: string;
    company: string | null;
    location: string | null;
    countries: { code: string; name: string }[];
    remote: boolean | null;
    source_url: string | null;
    found: boolean;
    saved: boolean;
    is_new: boolean;
    source: string | null;
    found_by: { trigger: 'scheduled' | 'manual'; at: string } | null;
    match_score: number | null;
    match_reason: string | null;
    documents_count: number;
    documents: Pick<DocumentSummary, 'type' | 'type_label' | 'status'>[];
    created_at: string | null;
};

export type WorkMode = 'any' | 'hybrid' | 'remote_only';

export type JobSearchPreferences = {
    locations: { place: string; mode: WorkMode }[];
    /** The setting for everywhere that is not a listed place. */
    remote_preference: WorkMode;
    keywords: string[];
    exclusions: string[];
    feeds: string[];
    boards: string[];
    min_score: number;
    salary_min: number | null;
    salary_max: number | null;
    salary_currency: string;
    currencies: string[];
    last_searched_at: string | null;
};

export type JobPosting = {
    id: number;
    title: string;
    company: string | null;
    source_url: string | null;
    description: string;
    saved: boolean;
};

export type DocumentStatus =
    | 'generating'
    | 'verifying'
    | 'needs_review'
    | 'verified'
    | 'approved'
    | 'failed';

export type DocumentSummary = {
    id: number;
    type: string;
    type_label: string;
    style_label: string;
    font_label: string;
    tone_label: string;
    language_label: string;
    status: DocumentStatus;
    created_at: string | null;
};

export type DocumentClaim = {
    id: number;
    section: 'about' | 'summary' | 'experience' | 'skills' | 'letter';
    group: number;
    kind: 'claim' | 'framing' | 'skill';
    text: string;
    status: 'pending' | 'supported' | 'unsupported';
    verifier_note: string | null;
    entry_heading: string | null;
    facts: { id: number; statement: string }[];
};

export type GeneratedDocument = {
    id: number;
    style: string;
    font: string;
    type: 'cv' | 'cover_letter';
    type_label: string;
    style_label: string;
    font_label: string;
    tone_label: string;
    personal_touch_label: string;
    language_label: string;
    status: DocumentStatus;
    is_processing: boolean;
    can_be_approved: boolean;
    approved_at: string | null;
    error: string | null;
    gaps: { requirement: string; note: string }[];
    job: { id: number; title: string; company: string | null } | null;
    claims: DocumentClaim[];
    markdown: string | null;
};

export type Paginated<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};
