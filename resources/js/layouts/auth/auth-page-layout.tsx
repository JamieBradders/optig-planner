import type { ReactNode } from 'react';
import AppLogo from '@/components/app-logo';

/**
 * The page around everything before signing in: setup, invites, sign-in and passwords. One narrow column in the middle of a white page, below
 * the logo.
 */
export default function AuthPageLayout({ children }: { children: ReactNode }) {
    return (
        <div className="flex min-h-svh flex-col items-center justify-center bg-background p-6 md:p-10">
            <div className="w-full max-w-sm">
                <div className="mb-4 text-center">
                    <AppLogo />
                </div>
                <main>{children}</main>
            </div>
        </div>
    );
}
