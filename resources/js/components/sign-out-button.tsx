import { Link, router } from '@inertiajs/react';
import type { ComponentProps } from 'react';
import { logout } from '@/routes';

/**
 * Signs someone out, and forgets the pages fetched for them so that the next person never sees one.
 */
export function SignOutButton({
    onClick,
    ...props
}: Omit<ComponentProps<typeof Link>, 'href' | 'as'>) {
    return (
        <Link
            {...props}
            href={logout()}
            as="button"
            onClick={(event) => {
                onClick?.(event);
                router.flushAll();
            }}
        />
    );
}
