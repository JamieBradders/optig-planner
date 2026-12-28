import { Head, usePage } from '@inertiajs/react';
import { BookOpen, LogOut, Plus } from 'lucide-react';
import type { ReactNode } from 'react';
import { AddPersonDialog } from '@/components/add-person-dialog';
import { InviteMenu } from '@/components/invite-menu';
import { PersonAvatar } from '@/components/person-avatar';
import { SignOutButton } from '@/components/sign-out-button';
import { Button } from '@/components/ui/button';
import { useLanguage } from '@/lib/language';
import { documentationUrl } from '@/lib/links';
import type { Person, Role } from '@/lib/people';
import { initialsOf, ROLES } from '@/lib/people';

type PersonDetails = Person & {
    role: Role;
    /** What they sign in with. Children have none. */
    email: string | null;
    /** A date without a time, such as 2019-01-08. */
    birthday: string | null;
    /** The invite they haven't accepted yet. Only adults are given its link. */
    invite: {
        expiresOn: string;
        isExpired: boolean;
        link: string | null;
    } | null;
};

const rowClass =
    '-mx-2.5 flex min-h-12 w-[calc(100%+--spacing(5))] items-center gap-3.5 rounded-lg px-2.5';
const iconClass = 'size-5 text-muted-foreground';

export default function Family({ details }: { details: PersonDetails[] }) {
    const hasMenus = details.some(({ invite }) => invite?.link);

    return (
        <>
            <Head title="Family" />

            <div className="border-t px-5 pb-6 md:hidden">
                <ul aria-label="People in the family">
                    {details.map((person) => (
                        <li
                            key={person.id}
                            className="flex min-h-19 items-center gap-3.5 border-b"
                        >
                            <PersonAvatar
                                initials={initialsOf(person, details)}
                                colour={person.colour}
                                isInvited={person.invite !== null}
                                className="size-12 text-[17px]"
                            />
                            <NameAndEmail person={person} />
                            <span className="text-sm text-text-soft">
                                {ROLES[person.role].name}
                            </span>
                            {person.invite?.link && (
                                <span className="-mr-3 -ml-2">
                                    <InviteMenu
                                        person={person}
                                        link={person.invite.link}
                                    />
                                </span>
                            )}
                        </li>
                    ))}
                </ul>

                {/* Desktops have these in the sidebar. */}
                <div className="mt-7">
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
            </div>

            <div className="px-8 pb-14 max-md:hidden">
                <div className="mx-auto max-w-190">
                    <p className="-mt-3 mb-6 text-[15px] text-muted-foreground">
                        Everyone has their own colour, which marks their events
                        and chores.
                    </p>
                    <table
                        aria-label="People in the family"
                        className="w-full table-fixed border-separate border-spacing-0 text-left"
                    >
                        <thead className="text-xs leading-normal text-muted-foreground">
                            <tr>
                                <Heading className="w-[48%]">Name</Heading>
                                <Heading className="w-[21%]">Role</Heading>
                                <Heading>Birthday</Heading>
                                {hasMenus && (
                                    <Heading className="w-8">
                                        <span className="sr-only">Actions</span>
                                    </Heading>
                                )}
                            </tr>
                        </thead>
                        <tbody>
                            {details.map((person) => (
                                <tr key={person.id}>
                                    <th
                                        scope="row"
                                        className="border-b py-3 pr-2 font-normal"
                                    >
                                        <span className="flex items-center gap-3">
                                            <PersonAvatar
                                                initials={initialsOf(
                                                    person,
                                                    details,
                                                )}
                                                colour={person.colour}
                                                isInvited={
                                                    person.invite !== null
                                                }
                                                className="size-9 text-sm leading-none"
                                            />
                                            <NameAndEmail person={person} />
                                        </span>
                                    </th>
                                    <td className="border-b py-3 pr-2">
                                        {ROLES[person.role].name}
                                    </td>
                                    <td className="border-b py-3 pr-2">
                                        {person.birthday && (
                                            <DayAndMonth
                                                date={person.birthday}
                                            />
                                        )}
                                    </td>
                                    {hasMenus && (
                                        <td className="border-b">
                                            {person.invite?.link && (
                                                <InviteMenu
                                                    person={person}
                                                    link={person.invite.link}
                                                />
                                            )}
                                        </td>
                                    )}
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </>
    );
}

function Heading({
    className = '',
    children,
}: {
    className?: string;
    children: ReactNode;
}) {
    return (
        <th scope="col" className={`border-b pb-2 font-medium ${className}`}>
            {children}
        </th>
    );
}

function NameAndEmail({ person }: { person: PersonDetails }) {
    const { auth } = usePage().props;

    return (
        <span className="min-w-0 flex-1 wrap-anywhere">
            <span className="block text-base leading-normal font-medium md:text-sm md:leading-normal">
                {person.name}
                {person.id === auth.personId && (
                    <span className="ml-1.5 text-sm font-normal text-muted-foreground">
                        You
                    </span>
                )}
            </span>
            <span className="block text-[13px] text-muted-foreground">
                {person.invite ? (
                    <>
                        {person.invite.isExpired
                            ? 'Invite expired '
                            : 'Invited, expires '}
                        <DayAndMonth date={person.invite.expiresOn} />
                    </>
                ) : (
                    (person.email ?? 'No sign-in')
                )}
            </span>
        </span>
    );
}

function DayAndMonth({ date }: { date: string }) {
    const language = useLanguage();

    // The date is the same everywhere, so it's read and written in UTC.
    return (
        <time dateTime={date}>
            {new Intl.DateTimeFormat(language, {
                day: 'numeric',
                month: 'long',
                timeZone: 'UTC',
            }).format(new Date(date))}
        </time>
    );
}

function AddPersonButton() {
    return (
        <AddPersonDialog>
            {(open) => (
                <Button
                    onClick={open}
                    className="shrink-0 gap-1.5 max-md:size-11 max-md:rounded-lg max-md:p-0 max-md:has-[>svg]:pl-0"
                >
                    <Plus aria-hidden="true" className="size-5 md:size-4" />
                    <span className="max-md:sr-only">Add person</span>
                </Button>
            )}
        </AddPersonDialog>
    );
}

Family.layout = {
    title: 'Family',
    titleWidth: 'family',
    action: <AddPersonButton />,
};
