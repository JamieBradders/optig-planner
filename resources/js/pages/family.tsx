import { Head } from '@inertiajs/react';
import { BookOpen } from 'lucide-react';
import { documentationUrl } from '@/lib/links';

export default function Family() {
    return (
        <>
            <Head title="Family" />
            {/* Desktops have this in the sidebar. */}
            <div className="border-t px-5 py-4 md:hidden">
                <a
                    href={documentationUrl}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="flex min-h-12 items-center gap-3.5 rounded-lg"
                >
                    <BookOpen
                        aria-hidden="true"
                        className="size-5 text-muted-foreground"
                    />
                    Documentation
                </a>
            </div>
        </>
    );
}

Family.layout = {
    title: 'Family',
    titleWidth: 'family',
};
