import { Form, Head, Link } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { AuthCardTitle } from '@/components/auth-card-title';
import { Field } from '@/components/field';
import PasswordInput from '@/components/password-input';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { authCardFieldSize } from '@/lib/auth-card';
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
                className="flex flex-col gap-4"
            >
                {({ processing, errors }) => {
                    // One message for both fields, so it never says which was wrong.
                    const error = [errors.email, errors.password]
                        .filter(Boolean)
                        .join(' ');
                    const describedBy = error ? 'sign-in-error' : undefined;

                    return (
                        <>
                            <AuthCardTitle>Sign in</AuthCardTitle>

                            {/* Everyone stays signed in until they sign out. */}
                            <input type="hidden" name="remember" value="1" />

                            {status && (
                                <p role="status" className="text-text-soft">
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
                                        className={authCardFieldSize}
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
                                        className={`${authCardFieldSize} md:pr-18`}
                                    />
                                )}
                            </Field>

                            <InputError
                                id="sign-in-error"
                                role="alert"
                                message={error}
                            />

                            <Button type="submit" size="lg">
                                {processing && <Spinner />}
                                Sign in
                            </Button>

                            <Button
                                asChild
                                variant="ghost"
                                className="self-center"
                            >
                                <Link href={request()}>
                                    Forgot your password?
                                </Link>
                            </Button>

                            <p className="border-t pt-4 text-center text-[13px] text-muted-foreground">
                                New here? Ask an adult in your family for an
                                invite.
                            </p>
                        </>
                    );
                }}
            </Form>
        </>
    );
}
