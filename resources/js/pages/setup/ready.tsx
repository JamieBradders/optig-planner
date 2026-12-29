import { Head, Link, usePage } from '@inertiajs/react';
import { Link as LinkIcon } from 'lucide-react';
import { AuthHeading } from '@/components/auth-heading';
import { SetupPersonRow } from '@/components/setup-person-row';
import { Button } from '@/components/ui/button';
import { copyInviteLink } from '@/lib/copy-invite-link';
import type { Person } from '@/lib/people';
import { today } from '@/routes';

type InvitedPerson = Person & {
    email: string;
    link: string;
    isEmailed: boolean;
};

/** Say who still needs to be sent their link. */
function whatToDo(isEmailOn: boolean, invited: InvitedPerson[]): string {
    const missed = invited.filter((person) => !person.isEmailed);

    if (missed.length === 0) {
        return 'We’ve emailed everyone an invite. You can also copy a link and send it yourself.';
    }

    if (!isEmailOn) {
        return 'Email isn’t set up on this server, so send each person their link. Each one works once, for 7 days.';
    }

    if (missed.length === invited.length) {
        return 'The emails couldn’t be sent, so send each person their link. Each one works once, for 7 days.';
    }

    const names = new Intl.ListFormat('en', {
        type: 'disjunction',
    }).format(missed.map((person) => person.name));

    return `We couldn’t email ${names}, so send them their link yourself. Everyone else has been emailed an invite.`;
}

export default function Ready({
    isEmailOn,
    invited,
}: {
    isEmailOn: boolean;
    invited: InvitedPerson[];
}) {
    const { people } = usePage().props;

    return (
        <>
            <Head title="You’re ready to go" />

            <div className="flex flex-col gap-6">
                <AuthHeading title="You’re ready to go">
                    {whatToDo(isEmailOn, invited)}
                </AuthHeading>

                <ul aria-label="People you invited">
                    {invited.map((person) => (
                        <SetupPersonRow
                            key={person.id}
                            person={person}
                            everyone={people}
                            email={person.email}
                            className="min-h-16"
                        >
                            <Button
                                variant="outline"
                                aria-label={`Copy invite link for ${person.name}`}
                                onClick={() => void copyInviteLink(person.link)}
                                className="shrink-0 gap-1.5 px-3 has-[>svg]:pl-3 md:has-[>svg]:pl-3"
                            >
                                <LinkIcon aria-hidden="true" />
                                Copy link
                            </Button>
                        </SetupPersonRow>
                    ))}
                </ul>

                <Button asChild>
                    <Link href={today()}>Open Planner</Link>
                </Button>
            </div>
        </>
    );
}
