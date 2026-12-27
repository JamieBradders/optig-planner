import type { ComponentProps, Ref } from 'react';
import { useState } from 'react';
import { Input } from '@/components/ui/input';
import { cn } from '@/lib/utils';

/**
 * A password field with a button that shows what was typed, so nobody has to type it twice.
 */
export default function PasswordInput({
    className,
    ref,
    ...props
}: Omit<ComponentProps<'input'>, 'type'> & { ref?: Ref<HTMLInputElement> }) {
    const [isShown, setIsShown] = useState(false);

    return (
        <div className="relative">
            <Input
                {...props}
                type={isShown ? 'text' : 'password'}
                className={cn('pr-18 md:pr-16', className)}
                ref={ref}
            />
            <button
                type="button"
                onClick={() => setIsShown((shown) => !shown)}
                className="absolute inset-y-0 right-0 rounded-md px-3 text-[13px] text-text-soft -outline-offset-2 hover:bg-accent"
                aria-label={isShown ? 'Hide password' : 'Show password'}
            >
                {isShown ? 'Hide' : 'Show'}
            </button>
        </div>
    );
}
