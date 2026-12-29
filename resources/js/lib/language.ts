import { useBrowserValue } from '@/hooks/use-browser-value';

/** The browser's language, for writing dates and times. The server draws the page in British English, as in the design. */
export function useLanguage(): string {
    return useBrowserValue(() => navigator.language, 'en-GB');
}
