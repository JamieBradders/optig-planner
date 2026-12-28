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
import { authCardFieldSize } from '@/lib/auth-card';
import { useBrowserTimeZone } from '@/lib/time-zones';
import { update } from '@/routes/setup/family';

const FIRST_DAYS = [
    { value: 'monday', label: 'Monday' },
    { value: 'saturday', label: 'Saturday' },
    { value: 'sunday', label: 'Sunday' },
];

export default function Family({ timeZones }: { timeZones: string[] }) {
    const fromBrowser = useBrowserTimeZone();
    const [chosen, setChosen] = useState<string | null>(null);
    const timeZone = chosen ?? fromBrowser;

    return (
        <>
            <Head title="Your family" />

            <Form
                {...update.form()}
                noValidate
                disableWhileProcessing
                className="flex flex-col gap-4"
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
                                    className={authCardFieldSize}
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
                                    className={authCardFieldSize}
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
                                {FIRST_DAYS.map(({ value, label }, index) => (
                                    <ChoiceTile
                                        key={value}
                                        type="radio"
                                        name="first_day_of_week"
                                        value={value}
                                        defaultChecked={index === 0}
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

                        <Button type="submit" size="lg">
                            {processing && <Spinner />}
                            Continue
                        </Button>
                    </>
                )}
            </Form>
        </>
    );
}
