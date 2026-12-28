import type { ReactNode } from 'react';
import AppLogo from '@/components/app-logo';

/**
 * The page around setup and sign-in: plain white with the logo at the left on a phone, and a white card below a centred logo on a desktop.
 */
export default function AuthCardLayout({ children }: { children: ReactNode }) {
    return (
        <div className="min-h-svh bg-background md:bg-sidebar">
            <div className="mx-auto w-full max-w-115 px-5 pt-7 pb-10 md:pt-14">
                <div className="mb-7 leading-normal md:mb-5 md:text-center">
                    <AppLogo className="text-[19px]" />
                </div>
                <main className="md:rounded-xl md:bg-card md:p-8 md:shadow-card">
                    {children}
                </main>
            </div>
        </div>
    );
}
