import { Head, Link } from '@inertiajs/react';
import { AuthCardTitle } from '@/components/auth-card-title';
import { Button } from '@/components/ui/button';
import { login } from '@/routes';

export default function Expired() {
    return (
        <>
            <Head title="This invite doesn’t work any more" />

            <div className="flex flex-col gap-4 leading-normal">
                <AuthCardTitle>This invite doesn’t work any more</AuthCardTitle>
                <p className="text-text-soft">
                    It has expired or already been used. Ask the person who sent
                    it for a new one.
                </p>
                <Button asChild variant="outline" size="lg">
                    <Link href={login()}>Already joined? Sign in</Link>
                </Button>
            </div>
        </>
    );
}
