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
    | 'connect'
    | 'privacy'
    | 'questions'
    | 'closing'
    | 'credit_before'
    | 'credit_after',
    string
>;

export type Links = Record<'home' | 'cv-from-job-ad' | 'how-it-works' | 'features' | 'faq' | 'connect-claude' | 'privacy', string>;

export type Language = { code: string; label: string; href: string };
