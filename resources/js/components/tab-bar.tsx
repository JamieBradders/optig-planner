import { Link } from '@inertiajs/react';
import { useCurrentUrl } from '@/hooks/use-current-url';
import { pages } from '@/lib/navigation';

/** The five tabs along the bottom of a phone. Desktops have the sidebar instead. */
export function TabBar() {
    const { isCurrentUrl } = useCurrentUrl();

    return (
        <nav
            aria-label="Main"
            className="sticky bottom-0 z-10 flex border-t bg-sidebar px-2 pt-1 pb-4 md:hidden"
        >
            {Object.values(pages).map(({ title, href, icon: Icon }) => (
                <Link
                    key={title}
                    href={href}
                    prefetch
                    aria-current={isCurrentUrl(href) ? 'page' : undefined}
                    className="flex min-h-13 flex-1 flex-col items-center justify-center gap-0.75 rounded-lg text-xs text-muted-foreground aria-[current=page]:font-semibold aria-[current=page]:text-foreground"
                >
                    <Icon
                        aria-hidden="true"
                        className="size-5 in-aria-[current=page]:stroke-[2.4]"
                    />
                    {title}
                </Link>
            ))}
        </nav>
    );
}
