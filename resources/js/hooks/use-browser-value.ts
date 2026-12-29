import { useSyncExternalStore } from 'react';

const neverChanges = () => () => {};

/** Something only the browser knows, such as its language. While the server draws the page, it is `onServer` instead. */
export function useBrowserValue(read: () => string, onServer: string): string {
    return useSyncExternalStore(neverChanges, read, () => onServer);
}
