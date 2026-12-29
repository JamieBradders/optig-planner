import { router } from '@inertiajs/react';
import { useEffect } from 'react';

let isGoingBack = false;

if (typeof window !== 'undefined') {
    window.addEventListener('popstate', () => {
        isGoingBack = true;
    });
    router.on('start', () => {
        isGoingBack = false;
    });
}

/**
 * Ask the server for a page again when the browser's Back or Forward button leads to it. Otherwise it is shown as it was, even if it has
 * been changed or closed since.
 */
export function useRefreshAfterBack(): void {
    useEffect(() => {
        if (isGoingBack) {
            isGoingBack = false;
            router.reload();
        }
    }, []);
}
