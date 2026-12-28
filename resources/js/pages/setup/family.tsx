import { Form, Head } from '@inertiajs/react';
import { useState } from 'react';
import { ChoiceTile } from '@/components/choice-tile';
import { Field } from '@/components/field';
import InputError from '@/components/input-error';
import { SetupHeading } from '@/components/setup-heading';
import { TimeZoneSelect } from '@/components/time-zone-select';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { useRefreshAfterBack } from '@/lib/refresh-after-back';
import { useBrowserTimeZone } from '@/lib/time-zones';
import { update } from '@/routes/setup/family';

const FIRST_DAYS = [
    { value: 'monday', label: 'Monday' },
    { value: 'saturday', label: 'Saturday' },
    { value: 'sunday', label: 'Sunday' },
];

type SavedFamily = {
    name: string | null;
    timezone: string | null;
    first_day_of_week: string | null;
};

type Props = {
    /** What was saved before, for someone who comes back to this step. */
    family: SavedFamily;
    timeZones: string[];
};

export default function Family(props: Props) {
    useRefreshAfterBack();

    // Start the form again when what was saved turns out to be different.
    return <FamilyForm key={JSON.stringify(props.family)} {...props} />;
}

function FamilyForm({ family, timeZones }: Props) {
    const fromBrowser = useBrowserTimeZone();
    const [chosen, setChosen] = useState(family.timezone);
    const timeZone = chosen ?? fromBrowser;

    return (
        <>
            <Head title="Your family" />

            <Form
                {...update.form()}
                noValidate
                disableWhileProcessing
                className="flex flex-col gap-6"
            >
                {({ processing, errors }) => (
                    <>
                        <SetupHeading step={2} title="Your family">
                            You can change these later in Family settings.
                        </SetupHeading>

                        <Field
                            label="Family name"
                            id="name"
                            error={errors.name}
                        >
                            {(control) => (
                                <Input
                                    {...control}
                                    name="name"
                                    autoComplete="off"
                                    required
                                    defaultValue={family.name ?? ''}
                                />
                            )}
                        </Field>

                        <Field
                            label="Time zone"
                            id="timezone"
                            help={
                                timeZone === fromBrowser
                                    ? 'Taken from your browser'
                                    : undefined
                            }
                            error={errors.timezone}
                        >
                            {(control) => (
                                <TimeZoneSelect
                                    {...control}
                                    name="timezone"
                                    timeZones={timeZones}
                                    value={timeZone}
                                    onChange={(event) =>
                                        setChosen(event.target.value)
                                    }
                                />
                            )}
                        </Field>

                        <fieldset
                            aria-describedby={
                                errors.first_day_of_week
                                    ? 'first-day-error'
                                    : undefined
                            }
                        >
                            <legend className="mb-1.5 font-medium">
                                Week starts on
                            </legend>
                            <div className="grid grid-cols-3 gap-2">
                                {FIRST_DAYS.map(({ value, label }) => (
                                    <ChoiceTile
                                        key={value}
                                        type="radio"
                                        name="first_day_of_week"
                                        value={value}
                                        defaultChecked={
                                            value ===
                                            (family.first_day_of_week ??
                                                'monday')
                                        }
                                        isShort
                                    >
                                        {label}
                                    </ChoiceTile>
                                ))}
                            </div>
                            <InputError
                                id="first-day-error"
                                role="alert"
                                message={errors.first_day_of_week}
                                className="mt-1.5"
                            />
                        </fieldset>

                        <Button type="submit">
                            {processing && <Spinner />}
                            Continue
                        </Button>
                    </>
                )}
            </Form>
        </>
    );
}
