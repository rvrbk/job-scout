export type Ui = Record<
    | 'home'
    | 'dashboard'
    | 'login'
    | 'register'
    | 'language'
    | 'how_it_works'
    | 'features'
    | 'faq'
    | 'guide'
    | 'questions'
    | 'closing'
    | 'credit_before'
    | 'credit_after',
    string
>;

export type Links = Record<'home' | 'cv-from-job-ad' | 'how-it-works' | 'features' | 'faq', string>;

export type Language = { code: string; label: string; href: string };
