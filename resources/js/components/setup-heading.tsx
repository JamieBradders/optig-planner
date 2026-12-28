import type { ReactNode } from 'react';
import { AuthHeading } from '@/components/auth-heading';

/**
 * Which step of setup this is, its title and perhaps a sentence about it.
 */
export function SetupHeading({
    step,
    title,
    children,
}: {
    step: 1 | 2 | 3;
    title: string;
    children?: ReactNode;
}) {
    return (
        <AuthHeading title={title} above={<>Step {step} of 3</>}>
            {children}
        </AuthHeading>
    );
}
