import type { ReactNode } from 'react';
import { useId } from 'react';
import InputError from '@/components/input-error';
import { Label } from '@/components/ui/label';
import { cn } from '@/lib/utils';

type ControlProps = {
    id: string;
    'aria-describedby': string | undefined;
    'aria-invalid': true | undefined;
};

/**
 * A label, a control and what is wrong with it. The control is a function, so it can be tied to its label and error.
 */
export function Field({
    label,
    hint,
    error,
    id,
    className,
    children,
}: {
    label: string;
    /** A few muted words after the label, such as "Optional". */
    hint?: string;
    error?: string;
    id?: string;
    className?: string;
    children: (control: ControlProps) => ReactNode;
}) {
    const generatedId = useId();
    const controlId = id ?? generatedId;
    const errorId = `${controlId}-error`;

    return (
        <div className={cn('grid min-w-0 content-start gap-1.5', className)}>
            <Label htmlFor={controlId}>
                {label}
                {hint && (
                    <span className="font-normal text-muted-foreground">
                        {hint}
                    </span>
                )}
            </Label>
            {children({
                id: controlId,
                'aria-describedby': error ? errorId : undefined,
                'aria-invalid': error ? true : undefined,
            })}
            <InputError id={errorId} role="alert" message={error} />
        </div>
    );
}
