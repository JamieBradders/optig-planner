import { Head, router, useForm, usePage } from '@inertiajs/react';
import { Plus, X } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { ChoiceTile } from '@/components/choice-tile';
import { Field } from '@/components/field';
import InputError from '@/components/input-error';
import { SetupHeading } from '@/components/setup-heading';
import { SetupPersonRow } from '@/components/setup-person-row';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import type { Person, PersonColour, Role } from '@/lib/people';
import { ROLE_CHOICES, ROLES } from '@/lib/people';
import { useRefreshAfterBack } from '@/lib/refresh-after-back';
import { family as familyStep, finish } from '@/routes/setup';
import { add, remove } from '@/routes/setup/people';

type Details = { role: Role; email: string | null };
type AddedPerson = Details & { id: string; name: string; colour: PersonColour };
type TypedPerson = { name: string; role: Role; email: string };

const NOBODY: TypedPerson = { name: '', role: 'adult', email: '' };

/** Whoever is still being typed, kept here so that going back a step in any way doesn't lose them. */
const halfTyped = { person: NOBODY };

export default function People({
    family,
    added,
}: {
    family: (Person & Details)[];
    /** The people to add on Finish. */
    added: AddedPerson[];
}) {
    const { auth, errors: pageErrors } = usePage().props;
    const form = useForm<TypedPerson>(halfTyped.person);
    const [isFinishing, setIsFinishing] = useState(false);
    const nameRef = useRef<HTMLInputElement>(null);

    useRefreshAfterBack();
    useEffect(() => {
        halfTyped.person = form.data;
    }, [form.data]);

    const { name, role, email } = form.data;
    const isTyping =
        name.trim() !== '' || (role !== 'child' && email.trim() !== '');
    const isBusy = form.processing || isFinishing;
    // They get a number like everyone else's only once they are created.
    const listed = added.map((person, index) => ({
        ...person,
        key: person.id,
        id: -1 - index,
    }));
    const everyone = [...family, ...listed];

    const addTyped = (onAdded: () => void): void => {
        form.submit(add(), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                form.setData(NOBODY);
                onAdded();
            },
        });
    };

    const finishSetup = (): void => {
        router.visit(finish(), {
            preserveScroll: true,
            preserveState: 'errors',
            onStart: () => setIsFinishing(true),
            onFinish: () => setIsFinishing(false),
        });
    };

    return (
        <>
            <Head title="Who’s in your family?" />

            <div className="flex flex-col gap-4">
                <SetupHeading step={3} title="Who’s in your family?" />

                <ul aria-label="People in your family">
                    {family.map((person) => (
                        <SetupPersonRow
                            key={person.id}
                            person={person}
                            everyone={everyone}
                            email={person.email}
                            isYou={person.id === auth.personId}
                        >
                            <RoleName role={person.role} />
                        </SetupPersonRow>
                    ))}
                    {listed.map((person) => (
                        <SetupPersonRow
                            key={person.key}
                            person={person}
                            everyone={everyone}
                            email={person.email}
                        >
                            <RoleName role={person.role} />
                            <Button
                                variant="ghost"
                                size="icon"
                                aria-label={`Take ${person.name} off`}
                                disabled={isBusy}
                                onClick={() =>
                                    router.visit(remove(person.key), {
                                        preserveScroll: true,
                                        preserveState: true,
                                    })
                                }
                                className="-mr-2 shrink-0 text-muted-foreground"
                            >
                                <X aria-hidden="true" />
                            </Button>
                        </SetupPersonRow>
                    ))}
                </ul>

                <form
                    noValidate
                    onSubmit={(event) => {
                        event.preventDefault();

                        if (!isBusy) {
                            addTyped(() => nameRef.current?.focus());
                        }
                    }}
                    className="flex flex-col gap-3 rounded-[10px] bg-panel p-3.5"
                >
                    <Field
                        label="Name"
                        id="person-name"
                        error={form.errors.name}
                    >
                        {(control) => (
                            <Input
                                {...control}
                                ref={nameRef}
                                autoComplete="off"
                                required
                                value={name}
                                onChange={(event) =>
                                    form.setData('name', event.target.value)
                                }
                            />
                        )}
                    </Field>

                    <fieldset>
                        <legend className="sr-only">Role</legend>
                        <div className="grid grid-cols-3 gap-2">
                            {ROLE_CHOICES.map((choice) => (
                                <ChoiceTile
                                    key={choice}
                                    type="radio"
                                    name="role"
                                    value={choice}
                                    checked={role === choice}
                                    onChange={() =>
                                        form.setData('role', choice)
                                    }
                                    isShort
                                    className="bg-background has-checked:bg-background"
                                >
                                    {ROLES[choice].name}
                                </ChoiceTile>
                            ))}
                        </div>
                        <p
                            aria-live="polite"
                            className="mt-2 text-[13px] leading-normal text-text-soft"
                        >
                            {ROLES[role].description}
                        </p>
                    </fieldset>

                    {role !== 'child' && (
                        <Field
                            label="Email"
                            id="person-email"
                            error={form.errors.email}
                        >
                            {(control) => (
                                <Input
                                    {...control}
                                    type="email"
                                    autoComplete="off"
                                    required
                                    value={email}
                                    onChange={(event) =>
                                        form.setData(
                                            'email',
                                            event.target.value,
                                        )
                                    }
                                />
                            )}
                        </Field>
                    )}

                    <Button
                        type="submit"
                        variant="outline"
                        disabled={isBusy}
                        className="gap-1.5 self-start"
                    >
                        <Plus aria-hidden="true" />
                        Add person
                    </Button>
                </form>

                <InputError role="alert" message={pageErrors.colour} />

                <div className="flex items-center gap-2">
                    <Button
                        variant="ghost"

                        disabled={isBusy}
                        onClick={() => router.visit(familyStep())}
                        className="px-3.5"
                    >
                        Back
                    </Button>
                    <Button
                        disabled={isBusy}
                        onClick={() =>
                            isTyping ? addTyped(finishSetup) : finishSetup()
                        }
                        className="flex-1"
                    >
                        {isBusy && <Spinner />}
                        {added.length > 0 || isTyping
                            ? 'Finish'
                            : 'Skip for now'}
                    </Button>
                </div>
            </div>
        </>
    );
}

function RoleName({ role }: { role: Role }) {
    return (
        <span className="text-[13px] text-text-soft">{ROLES[role].name}</span>
    );
}
