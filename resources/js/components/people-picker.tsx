import type { ReactNode } from 'react';
import { ChoiceTile } from '@/components/choice-tile';
import InputError from '@/components/input-error';
import { PersonAvatar } from '@/components/person-avatar';
import type { Person } from '@/lib/people';
import { initialsOf } from '@/lib/people';

/**
 * The tiles for choosing people in a form, such as "Who's going?".
 */
export function PeoplePicker({
    legend,
    people,
    value,
    onChange,
    error,
}: {
    legend: ReactNode;
    people: Person[];
    /** The ids of the people chosen, in the order they were chosen. */
    value: number[];
    onChange: (value: number[]) => void;
    error?: string;
}) {
    return (
        <fieldset>
            <legend className="mb-1.5 font-medium">{legend}</legend>
            <div className="grid grid-cols-2 gap-2">
                {people.map((person) => (
                    <ChoiceTile
                        key={person.id}
                        type="checkbox"
                        colour={person.colour}
                        checked={value.includes(person.id)}
                        onChange={(event) =>
                            onChange(
                                event.target.checked
                                    ? [...value, person.id]
                                    : value.filter((id) => id !== person.id),
                            )
                        }
                    >
                        <PersonAvatar
                            initials={initialsOf(person, people)}
                            colour={person.colour}
                        />
                        <span className="min-w-0 truncate">{person.name}</span>
                    </ChoiceTile>
                ))}
            </div>
            <InputError message={error} role="alert" className="mt-1.5" />
        </fieldset>
    );
}
