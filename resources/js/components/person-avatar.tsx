import type { ComponentProps } from 'react';
import type { Colour } from '@/lib/people';
import { cn } from '@/lib/utils';

/**
 * Someone's initials in a circle of their colour, or "All" in green for the whole family. It is hidden from screen readers, so put a
 * name beside it or label what holds it. Size it, and its text, through className.
 */
export function PersonAvatar({
    initials,
    colour,
    isInvited = false,
    className,
    ...props
}: {
    initials: string;
    colour: Colour;
    /** Whether they haven't accepted their invite yet. */
    isInvited?: boolean;
} & Omit<ComponentProps<'span'>, 'children'>) {
    return (
        <span
            data-slot="avatar"
            data-colour={colour}
            aria-hidden="true"
            className={cn(
                'grid size-6.5 shrink-0 place-items-center rounded-full text-[11px] leading-none font-semibold',
                isInvited
                    ? 'border-[1.5px] border-dashed border-person-dot text-person-ink'
                    : 'bg-person-bg text-person',
                className,
            )}
            {...props}
        >
            {initials}
        </span>
    );
}
