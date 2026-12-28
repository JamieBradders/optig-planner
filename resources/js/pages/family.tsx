import { Head } from '@inertiajs/react';
import { BookOpen, LogOut } from 'lucide-react';
import { SignOutButton } from '@/components/sign-out-button';
import { documentationUrl } from '@/lib/links';

const rowClass = 'flex min-h-12 w-full items-center gap-3.5 rounded-lg';
const iconClass = 'size-5 text-muted-foreground';

export default function Family() {
    return (
        <>
            <Head title="Family" />
            {/* Desktops have these in the sidebar. */}
            <div className="border-t px-5 py-4 md:hidden">
                <a
                    href={documentationUrl}
                    target="_blank"
                    rel="noopener noreferrer"
                    className={rowClass}
                >
                    <BookOpen aria-hidden="true" className={iconClass} />
                    Documentation
                </a>
                <SignOutButton className={rowClass}>
                    <LogOut aria-hidden="true" className={iconClass} />
                    Sign out
                </SignOutButton>
            </div>
        </>
    );
}

Family.layout = {
    title: 'Family',
    titleWidth: 'family',
};
