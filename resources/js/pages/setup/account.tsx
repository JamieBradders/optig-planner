import { Form, Head } from '@inertiajs/react';
import { Field } from '@/components/field';
import PasswordInput from '@/components/password-input';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/setup';

const fieldSize = 'md:h-9.5 md:px-3 md:text-[15px]';

export default function Account({ passwordRules }: { passwordRules: string }) {
    return (
        <>
            <Head title="Set up Planner" />

            <Form
                {...store.form()}
                noValidate
                disableWhileProcessing
                className="flex flex-col gap-4"
            >
                {({ processing, errors }) => (
                    <>
                        <div className="leading-normal">
                            <p className="mb-1.5 text-[13px] text-muted-foreground">
                                Step 1 of 3
                            </p>
                            <h1 className="text-[28px] leading-tight font-bold tracking-[-0.025em]">
                                Set up Planner
                            </h1>
                            <p className="mt-1.5 text-text-soft">
                                Create the first account on this server. You’ll
                                invite everyone else, because nobody can sign up
                                on their own.
                            </p>
                        </div>

                        <Field label="Your name" id="name" error={errors.name}>
                            {(control) => (
                                <Input
                                    {...control}
                                    name="name"
                                    autoComplete="given-name"
                                    required
                                    className={fieldSize}
                                />
                            )}
                        </Field>

                        <Field label="Email" id="email" error={errors.email}>
                            {(control) => (
                                <Input
                                    {...control}
                                    type="email"
                                    name="email"
                                    autoComplete="username"
                                    required
                                    className={fieldSize}
                                />
                            )}
                        </Field>

                        <Field
                            label="Password"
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
                                    className={`${fieldSize} md:pr-18`}
                                />
                            )}
                        </Field>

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
