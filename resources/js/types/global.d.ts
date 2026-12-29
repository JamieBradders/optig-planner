import type { Person } from '@/lib/people';
import type { Auth } from '@/types/auth';

declare module 'react' {
    interface InputHTMLAttributes<T> {
        passwordrules?: string;
    }
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            name: string;
            auth: Auth;
            /** Everyone in the family, or nobody when signed out. */
            people: Person[];
            sidebarOpen: boolean;
            [key: string]: unknown;
        };
    }
}
