import { Head, Link, usePage } from '@inertiajs/react';
import AppLogo from '@/components/app-logo';
import { Button } from '@/components/ui/button';
import { dashboard, login } from '@/routes';

export default function Welcome() {
    const { auth } = usePage().props;

    return (
        <>
            <Head title="" />
            <main className="flex min-h-svh flex-col items-center justify-center gap-6 p-6">
                <h1>
                    <AppLogo className="text-[22px]" />
                </h1>
                <Button asChild>
                    <Link href={auth.user ? dashboard() : login()}>
                        {auth.user ? 'Open Planner' : 'Sign in'}
                    </Link>
                </Button>
            </main>
        </>
    );
}
