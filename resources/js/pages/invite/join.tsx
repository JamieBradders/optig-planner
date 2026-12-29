import { Form, Head } from '@inertiajs/react';
import { AuthHeading } from '@/components/auth-heading';
import { Field } from '@/components/field';
import PasswordInput from '@/components/password-input';
import { PersonAvatar } from '@/components/person-avatar';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import type { Person, Role } from '@/lib/people';
import { initialsOf } from '@/lib/people';
import { accept } from '@/routes/invite';

/** What someone will be able to do once they join. A child is never invited. */
const ABILITIES: Record<Exclude<Role, 'child'>, string> = {
    adult: 'You’ll be able to change everything, including people and chores.',
    teenager:
        'You’ll be able to add events, use every list and tick off your chores.',
};

export default function Join({
    token,
    family,
    sender,
    person,
    email,
    passwordRules,
}: {
    token: string;
    family: string;
    sender: Person;
    person: Person & { role: Exclude<Role, 'child'> };
    email: string;
    passwordRules: string;
}) {
    // "The Taylor family" reads better as "Join the Taylor family".
    const title = `Join ${family.replace(/^The /, 'the ')}`;
    const avatarClass = 'size-12 text-[17px]';

    return (
        <>
            <Head title={title} />

            <Form
                {...accept.form(token)}
                noValidate
                disableWhileProcessing
                className="flex flex-col gap-6"
            >
                {({ processing, errors }) => (
                    <>
                        <div className="-mb-2 flex justify-center">
                            <PersonAvatar
                                initials={initialsOf(sender, [sender, person])}
                                colour={sender.colour}
                                className={avatarClass}
                            />
                            <PersonAvatar
                                initials={initialsOf(person, [sender, person])}
                                colour={person.colour}
                                className={`${avatarClass} -ml-2.5 ring-3 ring-background`}
                            />
                        </div>

                        <AuthHeading title={title}>
                            {sender.name} invited you to Planner.{' '}
                            {ABILITIES[person.role]}
                        </AuthHeading>

                        <Field label="Your name" id="name" error={errors.name}>
                            {(control) => (
                                <Input
                                    {...control}
                                    name="name"
                                    autoComplete="given-name"
                                    required
                                    defaultValue={person.name}
                                />
                            )}
                        </Field>

                        <div className="leading-normal">
                            <p className="font-medium">Email</p>
                            <p className="mt-0.5 wrap-anywhere text-text-soft">
                                {email}
                            </p>
                            {/* So that a password manager saves the password with the right address. */}
                            <input
                                type="email"
                                autoComplete="username"
                                value={email}
                                readOnly
                                hidden
                            />
                        </div>

                        <Field
                            label="Choose a password"
                            id="password"
                            help="At least 8 characters"
                            error={errors.password}
                        >
                            {(control) => (
                                <PasswordInput
                                    {...control}
                                    name="password"
                                    autoComplete="new-password"
                                    passwordrules={passwordRules}
                                    required
                                />
                            )}
                        </Field>

                        <Button type="submit">
                            {processing && <Spinner />}
                            Join
                        </Button>
                    </>
                )}
            </Form>
        </>
    );
}
