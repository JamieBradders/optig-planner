import type { ReactNode } from 'react';

/** The centred title of a page before signing in, with a sentence or two about it. */
export function AuthHeading({
    title,
    above,
    children,
}: {
    title: string;
    /** A few muted words over the title, such as "Step 1 of 3". */
    above?: ReactNode;
    children?: ReactNode;
}) {
    return (
        <div className="mb-2 text-center wrap-anywhere">
            {above && (
                <p className="mb-1 text-[13px] leading-normal text-muted-foreground">
                    {above}
                </p>
            )}
            <h1 className="text-center text-xl font-medium">{title}</h1>
            {children && (
                <p className="mt-2 text-sm text-balance text-muted-foreground">
                    {children}
                </p>
            )}
        </div>
    );
}
