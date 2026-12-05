export {};

declare global {
    interface Window {
        gtag?: (...args: unknown[]) => void;
        setCookieConsentLanguage?: (code: string) => void;
    }
}
