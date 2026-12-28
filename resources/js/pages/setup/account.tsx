import { Form, Head } from '@inertiajs/react';
import { Field } from '@/components/field';
import PasswordInput from '@/components/password-input';
import { SetupHeading } from '@/components/setup-heading';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { authCardFieldSize } from '@/lib/auth-card';
import { store } from '@/routes/setup';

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
                        <SetupHeading step={1} title="Set up Planner">
                            Create the first account on this server. You’ll
                            invite everyone else, because nobody can sign up on
                            their own.
                        </SetupHeading>

                        <Field label="Your name" id="name" error={errors.name}>
                            {(control) => (
                                <Input
                                    {...control}
                                    name="name"
                                    autoComplete="given-name"
                                    required
                                    className={authCardFieldSize}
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
                                    className={authCardFieldSize}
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
                                    className={`${authCardFieldSize} md:pr-18`}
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
