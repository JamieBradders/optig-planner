import type { ReactNode } from 'react';
import { PersonAvatar } from '@/components/person-avatar';
import type { Person } from '@/lib/people';
import { initialsOf } from '@/lib/people';
import { cn } from '@/lib/utils';

/** Someone in a list during setup, with what can be done about them at the end. */
export function SetupPersonRow({
    person,
    everyone,
    email,
    isYou = false,
    className,
    children,
}: {
    person: Person;
    everyone: Person[];
    /** Children have none. */
    email: string | null;
    isYou?: boolean;
    className?: string;
    children: ReactNode;
}) {
    return (
        <li
            className={cn(
                'flex min-h-14 items-center gap-3 border-b leading-normal',
                className,
            )}
        >
            <PersonAvatar
                initials={initialsOf(person, everyone)}
                colour={person.colour}
                className="size-9 text-sm leading-none"
            />
            <span className="min-w-0 flex-1 wrap-anywhere">
                <span className="block font-medium">
                    {person.name}
                    {isYou && (
                        <span className="ml-1.5 font-normal text-muted-foreground">
                            You
                        </span>
                    )}
                </span>
                <span className="block text-[13px] text-muted-foreground">
                    {email ?? 'No sign-in'}
                </span>
            </span>
            {children}
        </li>
    );
}
