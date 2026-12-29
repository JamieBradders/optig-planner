import { Check } from 'lucide-react';
import type { ComponentProps, ReactNode } from 'react';
import type { Colour } from '@/lib/people';
import { cn } from '@/lib/utils';

/**
 * A choice in a form: a whole tile to tap, with a tick once chosen. Give it a colour for a person. Without one it is outlined in black.
 * A row of short choices, such as days, is centred and has no tick.
 */
export function ChoiceTile({
    type,
    colour,
    isShort = false,
    className,
    children,
    ...props
}: {
    type: 'checkbox' | 'radio';
    colour?: Colour;
    isShort?: boolean;
    children: ReactNode;
} & Omit<ComponentProps<'input'>, 'type'>) {
    return (
        <label
            data-colour={colour}
            className={cn(
                'group relative flex min-h-11 items-center gap-2.5 rounded-lg px-2.5 ring-1 ring-input has-focus-visible:outline-2 has-focus-visible:outline-offset-1 has-focus-visible:outline-ring md:min-h-9.5',
                colour
                    ? 'has-checked:bg-person-soft has-checked:ring-person-dot'
                    : 'has-checked:bg-panel-chosen has-checked:ring-primary',
                isShort && 'justify-center',
                className,
            )}
        >
            <input
                {...props}
                type={type}
                className="absolute inset-0 size-full cursor-pointer opacity-0"
            />
            {children}
            {!isShort && (
                <Check
                    aria-hidden="true"
                    className="ml-auto hidden size-4 shrink-0 group-has-checked:block"
                />
            )}
        </label>
    );
}
