import { router, useForm, usePage } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { useRef, useState } from 'react';
import { ChoiceTile } from '@/components/choice-tile';
import { ColourPicker } from '@/components/colour-picker';
import { Field } from '@/components/field';
import { FormDialog } from '@/components/form-dialog';
import { Input } from '@/components/ui/input';
import type { PersonColour } from '@/lib/people';
import { PERSON_COLOURS, ROLES } from '@/lib/people';
import { store } from '@/routes/people';

const EMPTY = { name: '', birthday: '' };

/**
 * The form that adds someone to the family. It gives `children` what opens it, and shows nothing to people who can't add anyone.
 */
export function AddPersonDialog({
    children,
}: {
    children: (open: () => void) => ReactNode;
}) {
    const { auth, people } = usePage().props;
    const [isOpen, setIsOpen] = useState(false);
    const [chosen, setChosen] = useState<PersonColour | null>(null);
    const form = useForm(EMPTY);
    const birthdayRef = useRef<HTMLInputElement>(null);

    if (!auth.canAddPeople) {
        return null;
    }

    const isFree = (colour: PersonColour): boolean =>
        people.every((person) => person.colour !== colour);
    // Someone else may take the chosen colour while the form is open.
    const colour =
        chosen && isFree(chosen) ? chosen : PERSON_COLOURS.find(isFree);
    const isFull = colour === undefined;
    const errors: Partial<Record<string, string>> = form.errors;

    const open = (): void => {
        // Not reset(), which would bring back whoever was added last.
        form.setData(EMPTY);
        form.clearErrors();
        setChosen(null);
        setIsOpen(true);
    };

    const submit = (): void => {
        // The browser calls a date that is half typed, or can't exist, empty. Sent like that, it would be lost without a word.
        if (birthdayRef.current?.validity.badInput) {
            form.setError('birthday', 'Enter a real date.');

            return;
        }

        form.transform((data) => ({ ...data, role: 'child', colour }));
        form.submit(store(), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                // Pages fetched ahead of time don't have this person yet.
                router.flushAll();
                setIsOpen(false);
            },
        });
    };

    return (
        <>
            {children(open)}

            <FormDialog
                open={isOpen}
                onOpenChange={setIsOpen}
                title="Add a person"
                action="Add person"
                onSubmit={submit}
                processing={form.processing}
            >
                <Field label="Name" id="person-name" error={errors.name}>
                    {(control) => (
                        <Input
                            {...control}
                            autoComplete="off"
                            required
                            value={form.data.name}
                            onChange={(event) =>
                                form.setData('name', event.target.value)
                            }
                        />
                    )}
                </Field>

                {/* Adults and teenagers need an invite, so they can't be added yet. */}
                <fieldset>
                    <legend className="mb-1.5 font-medium">
                        What can they do?
                    </legend>
                    <ChoiceTile
                        type="radio"
                        name="role"
                        value="child"
                        defaultChecked
                        className="px-3 py-2"
                    >
                        <span>
                            <span className="block font-medium">
                                {ROLES.child.name}
                            </span>
                            <span className="block text-[13px] text-text-soft">
                                {ROLES.child.description}
                            </span>
                        </span>
                    </ChoiceTile>
                </fieldset>

                <ColourPicker
                    people={people}
                    value={colour}
                    onChange={setChosen}
                    error={
                        isFull
                            ? `Your family already has ${PERSON_COLOURS.length} people, which is the most Planner can hold.`
                            : errors.colour
                    }
                />

                <Field
                    label="Birthday"
                    hint="Optional, shown in the calendar"
                    id="person-birthday"
                    error={errors.birthday}
                >
                    {(control) => (
                        <Input
                            {...control}
                            ref={birthdayRef}
                            type="date"
                            value={form.data.birthday}
                            onChange={(event) =>
                                form.setData('birthday', event.target.value)
                            }
                        />
                    )}
                </Field>
            </FormDialog>
        </>
    );
}
