import { PersonAvatar } from '@/components/person-avatar';
import type { Colour, Person } from '@/lib/people';
import { initialsOf } from '@/lib/people';
import { cn } from '@/lib/utils';

/**
 * Chooses whose things a page shows: everyone's, or one person's. On a phone it is a row of avatars, which scrolls if the family is
 * large. On a desktop it is a row of chips.
 */
export function PeopleFilter({
    label,
    people,
    value,
    onChange,
    className,
}: {
    /** What is being filtered, such as "Whose events to show". */
    label: string;
    people: Person[];
    /** The id of the person chosen, or null for everyone. */
    value: number | null;
    onChange: (value: number | null) => void;
    className?: string;
}) {
    return (
        <div
            role="group"
            aria-label={label}
            className={cn(
                'flex justify-between overflow-x-auto px-1 pt-1 pb-2 md:flex-wrap md:justify-start md:gap-1.5 md:overflow-visible md:p-0',
                className,
            )}
        >
            <FilterButton
                name="Everyone"
                initials="All"
                colour="family"
                isChosen={value === null}
                onClick={() => onChange(null)}
            />
            {people.map((person) => (
                <FilterButton
                    key={person.id}
                    name={person.name}
                    initials={initialsOf(person, people)}
                    colour={person.colour}
                    isChosen={value === person.id}
                    onClick={() => onChange(person.id)}
                />
            ))}
        </div>
    );
}

function FilterButton({
    name,
    initials,
    colour,
    isChosen,
    onClick,
}: {
    name: string;
    initials: string;
    colour: Colour;
    isChosen: boolean;
    onClick: () => void;
}) {
    return (
        <button
            type="button"
            data-colour={colour}
            aria-pressed={isChosen}
            onClick={onClick}
            className={cn(
                'flex w-16 shrink-0 flex-col items-center gap-1.5 rounded-lg py-1 text-xs -outline-offset-2 md:h-8 md:w-auto md:max-w-60 md:flex-row md:gap-1.75 md:rounded-full md:py-0 md:pr-3 md:pl-1.25 md:text-[13px] md:font-medium md:outline-offset-1',
                isChosen
                    ? 'font-semibold md:bg-person-bg md:text-person'
                    : 'text-muted-foreground md:text-text-soft md:hover:bg-accent',
            )}
        >
            <PersonAvatar
                initials={initials}
                colour={colour}
                className={cn(
                    'size-9.5 text-sm md:size-5.5 md:text-[10px]',
                    isChosen &&
                        'ring-2 ring-person-dot ring-offset-2 md:bg-white md:text-person-ink md:ring-0 md:ring-offset-0',
                )}
            />
            <span className="max-w-full min-w-0 truncate">{name}</span>
        </button>
    );
}
