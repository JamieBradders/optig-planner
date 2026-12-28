import type { ReactNode } from 'react';

/**
 * Which step of setup this is, its title and a sentence about it.
 */
export function SetupHeading({
    step,
    title,
    children,
}: {
    step: 1 | 2 | 3;
    title: string;
    children: ReactNode;
}) {
    return (
        <div className="leading-normal">
            <p className="mb-1.5 text-[13px] text-muted-foreground">
                Step {step} of 3
            </p>
            <h1 className="text-[28px] leading-tight font-bold tracking-[-0.025em]">
                {title}
            </h1>
            <p className="mt-1.5 text-text-soft">{children}</p>
        </div>
    );
}
