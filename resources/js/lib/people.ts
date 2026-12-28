/** The colours a person can have, in the order they are offered. The deep ones are for the ninth person onwards. */
export const PERSON_COLOURS = [
    'sky',
    'indigo',
    'purple',
    'pink',
    'red',
    'orange',
    'yellow',
    'brown',
    'sky-deep',
    'indigo-deep',
    'purple-deep',
    'pink-deep',
    'red-deep',
    'orange-deep',
    'yellow-deep',
    'brown-deep',
] as const;

export type PersonColour = (typeof PERSON_COLOURS)[number];

/** What a colour is called, such as "Sky" or "Deep sky". */
export function colourName(colour: PersonColour): string {
    const [name, isDeep] = colour.split('-');

    return isDeep ? `Deep ${name}` : name[0].toUpperCase() + name.slice(1);
}

/** What someone is allowed to do, and how a form explains it. */
export const ROLES = {
    adult: {
        name: 'Adult',
        description: 'Can change everything, including people and chores.',
    },
    teenager: {
        name: 'Teenager',
        description:
            'Adds events, uses every list and ticks off their own chores.',
    },
    child: {
        name: 'Child',
        description: 'Has no sign-in. Adults tick things off for them.',
    },
};

export type Role = keyof typeof ROLES;

/** The roles in the order a form offers them. */
export const ROLE_CHOICES: Role[] = ['adult', 'teenager', 'child'];

/** Every colour an avatar, dot or bar can have. Green means the whole family, and grey someone who has been removed. */
export type Colour = PersonColour | 'family' | 'removed';

export type Person = {
    id: number;
    name: string;
    colour: PersonColour | 'removed';
    /** Whether they haven't accepted their invite yet. */
    isInvited?: boolean;
};

/**
 * What a person's avatar says: the first letter of their name, or the first two if someone else's name starts with the same one.
 */
export function initialsOf(
    person: Pick<Person, 'id' | 'name'>,
    everyone: Pick<Person, 'id' | 'name'>[],
): string {
    const letters = Array.from(person.name.trim());
    const first = letters[0]?.toLocaleUpperCase() ?? '';
    const isShared = everyone.some(
        (other) =>
            other.id !== person.id &&
            Array.from(other.name.trim())[0]?.toLocaleUpperCase() === first,
    );

    return isShared ? first + (letters[1]?.toLocaleLowerCase() ?? '') : first;
}
