import { Form, Head } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { AuthHeading } from '@/components/auth-heading';
import { Field } from '@/components/field';
import PasswordInput from '@/components/password-input';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

export default function Login({ status }: { status?: string }) {
    return (
        <>
            <Head title="Sign in" />

            <Form
                {...store.form()}
                noValidate
                disableWhileProcessing
                resetOnError={['password']}
                className="flex flex-col gap-6"
            >
                {({ processing, errors }) => {
                    // One message for both fields, so it never says which was wrong.
                    const error = [errors.email, errors.password]
                        .filter(Boolean)
                        .join(' ');
                    const describedBy = error ? 'sign-in-error' : undefined;

                    return (
                        <>
                            <AuthHeading title="Sign in">
                                New here? Ask an adult in your family for an
                                invite.
                            </AuthHeading>

                            {/* Everyone stays signed in until they sign out. */}
                            <input type="hidden" name="remember" value="1" />

                            {status && (
                                <p
                                    role="status"
                                    className="text-center text-sm text-text-soft"
                                >
                                    {status}
                                </p>
                            )}

                            <Field label="Email" id="email">
                                {(control) => (
                                    <Input
                                        {...control}
                                        type="email"
                                        name="email"
                                        autoComplete="username"
                                        required
                                        aria-describedby={describedBy}
                                    />
                                )}
                            </Field>

                            <Field label="Password" id="password">
                                {(control) => (
                                    <PasswordInput
                                        {...control}
                                        name="password"
                                        autoComplete="current-password"
                                        required
                                        aria-describedby={describedBy}
                                    />
                                )}
                            </Field>

                            <InputError
                                id="sign-in-error"
                                role="alert"
                                message={error}
                            />

                            <Button type="submit">
                                {processing && <Spinner />}
                                Sign in
                            </Button>

                            <p className="text-center text-sm">
                                <TextLink href={request()}>
                                    Forgot your password?
                                </TextLink>
                            </p>
                        </>
                    );
                }}
            </Form>
        </>
    );
}
