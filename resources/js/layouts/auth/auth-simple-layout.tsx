import { AuthHeading } from '@/components/auth-heading';
import AuthPageLayout from '@/layouts/auth/auth-page-layout';
import type { AuthLayoutProps } from '@/types';

export default function AuthSimpleLayout({
    children,
    title = '',
    description,
}: AuthLayoutProps) {
    return (
        <AuthPageLayout>
            <div className="flex flex-col gap-6">
                <AuthHeading title={title}>{description}</AuthHeading>
                <div>{children}</div>
            </div>
        </AuthPageLayout>
    );
}
