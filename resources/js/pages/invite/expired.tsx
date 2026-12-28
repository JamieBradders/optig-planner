import { Head, Link } from '@inertiajs/react';
import { AuthHeading } from '@/components/auth-heading';
import { Button } from '@/components/ui/button';
import { login } from '@/routes';

export default function Expired() {
    return (
        <>
            <Head title="This invite doesn’t work any more" />

            <div className="flex flex-col gap-6">
                <AuthHeading title="This invite doesn’t work any more">
                    It has expired or already been used. Ask the person who sent
                    it for a new one.
                </AuthHeading>
                <Button asChild variant="outline">
                    <Link href={login()}>Already joined? Sign in</Link>
                </Button>
            </div>
        </>
    );
}
