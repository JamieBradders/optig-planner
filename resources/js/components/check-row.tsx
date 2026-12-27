import type { ReactNode } from 'react';
import { Checkbox } from '@/components/ui/checkbox';
import { cn } from '@/lib/utils';

/**
 * Something to tick off. The whole row can be tapped, and its name is crossed out once done.
 */
export function CheckRow({
    checked,
    onCheckedChange,
    disabled = false,
    className,
    children,
}: {
    checked: boolean;
    onCheckedChange: (checked: boolean) => void;
    disabled?: boolean;
    className?: string;
    children: ReactNode;
}) {
    return (
        <label
            className={cn(
                'flex min-h-11 items-center gap-3 md:min-h-8',
                !disabled && 'cursor-pointer',
                className,
            )}
        >
            <Checkbox
                checked={checked}
                disabled={disabled}
                onCheckedChange={(value) => onCheckedChange(value === true)}
            />
            <span
                className={cn(checked && 'text-muted-foreground line-through')}
            >
                {children}
            </span>
        </label>
    );
}
