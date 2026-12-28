import { Head, Link, router, usePage } from '@inertiajs/react';
import { AuthHeading } from '@/components/auth-heading';
import { SignOutButton } from '@/components/sign-out-button';
import { Button } from '@/components/ui/button';
import { today } from '@/routes';

export default function SignedIn({
    invited,
    signedInAs,
}: {
    invited: string;
    signedInAs: string;
}) {
    const { url } = usePage();

    return (
        <>
            <Head title="You’re already signed in" />

            <div className="flex flex-col gap-6">
                <AuthHeading title="You’re already signed in">
                    This invite is for {invited}, but you’re signed in as{' '}
                    {signedInAs}. Sign out to use it, or send the link to{' '}
                    {invited}.
                </AuthHeading>
                <div className="flex flex-col gap-2">
                    <Button asChild variant="outline">
                        {/* Signing out leads to the sign-in page, so come back to the invite from there. */}
                        <SignOutButton onSuccess={() => router.visit(url)}>
                            Sign out
                        </SignOutButton>
                    </Button>
                    <Button asChild variant="ghost">
                        <Link href={today()}>Go to Planner</Link>
                    </Button>
                </div>
            </div>
        </>
    );
}
