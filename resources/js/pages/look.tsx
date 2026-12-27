import { Head } from '@inertiajs/react';
import { Ellipsis, Plus } from 'lucide-react';
import type { ReactNode } from 'react';
import { useState } from 'react';
import AppLogo from '@/components/app-logo';
import { CheckRow } from '@/components/check-row';
import { ChoiceTile } from '@/components/choice-tile';
import { ConfirmDialog } from '@/components/confirm-dialog';
import { Field } from '@/components/field';
import { FormDialog } from '@/components/form-dialog';
import PasswordInput from '@/components/password-input';
import { PeopleFilter } from '@/components/people-filter';
import { PeoplePicker } from '@/components/people-picker';
import { PersonAvatar } from '@/components/person-avatar';
import { ProgressBar } from '@/components/progress-bar';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Input } from '@/components/ui/input';
import type { Person, PersonColour } from '@/lib/people';
import { initialsOf, PERSON_COLOURS } from '@/lib/people';

const FAMILY: Person[] = [
    { id: 1, name: 'Sam', colour: 'sky' },
    { id: 2, name: 'Priya', colour: 'pink' },
    { id: 3, name: 'Nora', colour: 'purple' },
    { id: 4, name: 'Theo', colour: 'orange' },
];

const LONG_NAME = 'Maximiliana-Alexandrina Featherstonehaugh';

const LARGE_FAMILY: Person[] = PERSON_COLOURS.map((colour, index) => ({
    id: index + 1,
    name: index === 1 ? LONG_NAME : `Person ${index + 1}`,
    colour,
}));

const SHARED_LETTERS: Person[] = [
    { id: 1, name: 'Nadia', colour: 'indigo-deep' },
    { id: 2, name: 'Nora', colour: 'purple' },
    { id: 3, name: 'Theo', colour: 'orange' },
];

/**
 * Every shared control on one page, for comparing with the design. Only developers can open it.
 */
export default function Look() {
    const [filter, setFilter] = useState<number | null>(null);
    const [isDone, setIsDone] = useState(true);

    return (
        <>
            <Head title="Shared controls" />
            <main className="mx-auto grid max-w-[760px] grid-cols-[minmax(0,1fr)] gap-10 px-5 py-8">
                <header>
                    <AppLogo />
                    <h1 className="mt-4 text-[28px] leading-tight font-bold tracking-[-0.025em]">
                        Shared controls
                    </h1>
                </header>

                <Section title="People filter">
                    <PeopleFilter
                        label="Whose events to show"
                        people={FAMILY}
                        value={filter}
                        onChange={setFilter}
                    />
                    <PeopleFilter
                        label="A family of sixteen"
                        people={LARGE_FAMILY}
                        value={2}
                        onChange={() => {}}
                        className="mt-4"
                    />
                </Section>

                <Section title="Buttons" name="buttons">
                    <div className="flex flex-wrap gap-2">
                        <NewEventForm />
                        <Button variant="ghost">Quiet</Button>
                        <Button variant="outline">Outlined</Button>
                        <Button variant="outline" className="text-danger-text">
                            Delete list
                        </Button>
                        <Button disabled>Disabled</Button>
                    </div>
                </Section>

                <Section title="Menu and confirmation">
                    <div className="flex items-center gap-2">
                        <RemovePerson name="Nora" />
                        <DropdownMenu>
                            <DropdownMenuTrigger asChild>
                                <Button
                                    variant="ghost"
                                    size="icon"
                                    aria-label="Actions for Nora"
                                    className="text-muted-foreground"
                                >
                                    <Ellipsis />
                                </Button>
                            </DropdownMenuTrigger>
                            <DropdownMenuContent
                                align="start"
                                className="min-w-54"
                            >
                                <DropdownMenuItem>Edit</DropdownMenuItem>
                                <DropdownMenuItem>
                                    Copy invite link
                                </DropdownMenuItem>
                                <DropdownMenuItem variant="destructive">
                                    Remove
                                </DropdownMenuItem>
                            </DropdownMenuContent>
                        </DropdownMenu>
                    </div>
                    <div className="mt-2">
                        <RemovePerson name={LONG_NAME} label="A long name" />
                    </div>
                </Section>

                <Section title="Fields">
                    <div className="grid max-w-[412px] gap-3.5">
                        <Field label="Email">
                            {(control) => <Input {...control} type="email" />}
                        </Field>
                        <Field
                            label="Password"
                            error="Use at least 8 characters."
                        >
                            {(control) => <PasswordInput {...control} />}
                        </Field>
                    </div>
                </Section>

                <Section title="Tick boxes">
                    <CheckRow checked={isDone} onCheckedChange={setIsDone}>
                        Load the washing machine
                    </CheckRow>
                    <CheckRow checked={!isDone} onCheckedChange={() => {}}>
                        Cook dinner
                    </CheckRow>
                    <CheckRow
                        checked={false}
                        disabled
                        onCheckedChange={() => {}}
                    >
                        Someone else’s chore
                    </CheckRow>
                </Section>

                <Section title="Progress" name="progress">
                    <div className="grid max-w-[412px] gap-3">
                        <ProgressBar done={1} total={2} colour="sky" />
                        <ProgressBar done={2} total={3} colour="purple" />
                        <ProgressBar done={1} total={3} colour="orange-deep" />
                        <ProgressBar done={3} total={3} colour="pink" />
                    </div>
                </Section>

                <Section title="Avatars">
                    <div className="flex items-center gap-2">
                        <PersonAvatar initials="All" colour="family" />
                        <PersonAvatar initials="N" colour="purple" isInvited />
                        <PersonAvatar
                            initials="N"
                            colour="purple-deep"
                            isInvited
                        />
                        <PersonAvatar initials="R" colour="removed" />
                    </div>
                    <div
                        data-test="shared-initials"
                        className="mt-3 flex items-center gap-2"
                    >
                        {SHARED_LETTERS.map((person) => (
                            <PersonAvatar
                                key={person.id}
                                initials={initialsOf(person, SHARED_LETTERS)}
                                colour={person.colour}
                            />
                        ))}
                    </div>
                </Section>

                <Section title="Colours" name="colours">
                    <ul className="grid grid-cols-4 gap-x-2 gap-y-8 md:grid-cols-8">
                        {PERSON_COLOURS.slice(0, 8).map((colour, index) => (
                            <li key={colour} className="grid gap-4">
                                <ColourSample colour={colour} />
                                <ColourSample
                                    colour={PERSON_COLOURS[index + 8]}
                                />
                            </li>
                        ))}
                    </ul>
                </Section>
            </main>
        </>
    );
}

/** A colour as an avatar and as a dot in the calendar. */
function ColourSample({ colour }: { colour: PersonColour }) {
    return (
        <div
            data-colour={colour}
            className="grid justify-items-center gap-2 text-center text-xs text-person-ink"
        >
            <PersonAvatar
                initials="S"
                colour={colour}
                className="size-8 text-xs"
            />
            <span
                data-test="dot"
                aria-hidden="true"
                className="size-1.5 rounded-full bg-person-dot"
            />
            {colour}
        </div>
    );
}

function Section({
    title,
    name,
    children,
}: {
    title: string;
    name?: string;
    children: ReactNode;
}) {
    return (
        <section data-test={name}>
            <h2 className="mb-3 font-semibold">{title}</h2>
            {children}
        </section>
    );
}

function NewEventForm() {
    const [isOpen, setIsOpen] = useState(false);
    const [title, setTitle] = useState('');
    const [error, setError] = useState<string>();
    const [people, setPeople] = useState([1]);

    const submit = (): void => {
        if (title.trim() === '') {
            setError('Say what’s happening.');

            return;
        }

        setIsOpen(false);
    };

    return (
        <>
            <Button onClick={() => setIsOpen(true)}>
                <Plus />
                New event
            </Button>

            <FormDialog
                open={isOpen}
                onOpenChange={setIsOpen}
                title="New event"
                action="Add event"
                onSubmit={submit}
            >
                <Field label="What’s happening?" id="title" error={error}>
                    {(control) => (
                        <Input
                            {...control}
                            autoComplete="off"
                            value={title}
                            onChange={(event) => setTitle(event.target.value)}
                        />
                    )}
                </Field>

                <div className="flex gap-3">
                    <Field label="Day" className="flex-[1.3]">
                        {(control) => (
                            <Input
                                {...control}
                                type="date"
                                defaultValue="2026-12-23"
                            />
                        )}
                    </Field>
                    <Field label="Starts" className="flex-1">
                        {(control) => (
                            <Input
                                {...control}
                                type="time"
                                defaultValue="17:00"
                            />
                        )}
                    </Field>
                </div>

                <PeoplePicker
                    legend="Who’s going?"
                    people={FAMILY}
                    value={people}
                    onChange={setPeople}
                />

                <fieldset>
                    <legend className="mb-1.5 font-medium">
                        What should change?
                    </legend>
                    <div className="grid gap-2">
                        {['Just this one', 'Every one'].map((choice, index) => (
                            <ChoiceTile
                                key={choice}
                                type="radio"
                                name="scope"
                                value={choice}
                                defaultChecked={index === 0}
                            >
                                {choice}
                            </ChoiceTile>
                        ))}
                    </div>
                </fieldset>
            </FormDialog>
        </>
    );
}

function RemovePerson({ name, label }: { name: string; label?: string }) {
    const [isOpen, setIsOpen] = useState(false);

    return (
        <>
            <Button
                variant="outline"
                className="text-danger-text"
                onClick={() => setIsOpen(true)}
            >
                {label ?? `Remove ${name}`}
            </Button>

            <ConfirmDialog
                open={isOpen}
                onOpenChange={setIsOpen}
                title={`Remove ${name}?`}
                description={`${name} won’t be able to sign in any more. Their events stay in the calendar, and their chores are marked “Needs someone”.`}
                action={`Remove ${name}`}
                onConfirm={() => setIsOpen(false)}
            />
        </>
    );
}
