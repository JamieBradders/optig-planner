import InputError from '@/components/input-error';
import type { Person, PersonColour } from '@/lib/people';
import { colourName, initialsOf, PERSON_COLOURS } from '@/lib/people';
import { cn } from '@/lib/utils';

/**
 * The sixteen colours, with the deep ones below. A taken one is faded, shows whose it is and can't be chosen.
 */
export function ColourPicker({
    people,
    value,
    onChange,
    error,
}: {
    people: Person[];
    value: PersonColour | undefined;
    onChange: (value: PersonColour) => void;
    error?: string;
}) {
    return (
        <fieldset aria-describedby={error ? 'colour-error' : undefined}>
            <legend className="mb-2 font-medium">Colour</legend>
            <div className="-mx-1 grid grid-cols-8 justify-items-center">
                {PERSON_COLOURS.map((colour) => {
                    const owner = people.find(
                        (person) => person.colour === colour,
                    );

                    return (
                        <label
                            key={colour}
                            data-colour={colour}
                            className="relative grid h-11 w-10 place-items-center md:w-11"
                        >
                            <input
                                type="radio"
                                name="colour"
                                value={colour}
                                checked={value === colour}
                                disabled={owner !== undefined}
                                onChange={() => onChange(colour)}
                                aria-label={
                                    owner
                                        ? `${colourName(colour)}, used by ${owner.name}`
                                        : colourName(colour)
                                }
                                className="peer absolute inset-0 size-full cursor-pointer opacity-0 disabled:cursor-default"
                            />
                            <span
                                aria-hidden="true"
                                className={cn(
                                    'grid size-8.5 place-items-center rounded-full bg-person-bg text-xs leading-none font-semibold text-person ring-person-dot ring-offset-2 peer-checked:ring-2 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-5 peer-focus-visible:outline-ring md:size-8',
                                    owner && 'opacity-45',
                                )}
                            >
                                {owner && initialsOf(owner, people)}
                            </span>
                        </label>
                    );
                })}
            </div>
            <InputError
                id="colour-error"
                role="alert"
                message={error}
                className="mt-1.5"
            />
        </fieldset>
    );
}
