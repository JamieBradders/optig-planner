import { X } from 'lucide-react';
import type { ReactNode, RefObject } from 'react';
import { SheetDialog, SheetDialogTitle } from '@/components/sheet-dialog';
import { Button } from '@/components/ui/button';

/**
 * A form for adding or changing something: a 460px dialog on a desktop, and a sheet from the bottom on a phone.
 */
export function FormDialog({
    open,
    onOpenChange,
    title,
    action,
    onSubmit,
    processing = false,
    returnFocusTo,
    children,
}: {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    title: string;
    /** The name of the button that submits it, such as "Add event". */
    action: string;
    onSubmit: () => void;
    processing?: boolean;
    /** What to focus on closing. Needed when the form was opened from a menu. */
    returnFocusTo?: RefObject<HTMLElement | null>;
    children: ReactNode;
}) {
    return (
        <SheetDialog
            open={open}
            onOpenChange={onOpenChange}
            returnFocusTo={returnFocusTo}
            aria-describedby={undefined}
            className="md:max-w-[460px]"
        >
            <form
                noValidate
                onSubmit={(event) => {
                    event.preventDefault();
                    // A form opened from inside another one mustn't submit that one too.
                    event.stopPropagation();
                    onSubmit();
                }}
                className="grid gap-3.5"
            >
                <SheetDialogTitle className="flex min-h-11 items-center pr-11 md:min-h-8 md:pr-8">
                    {title}
                </SheetDialogTitle>

                {children}

                <Button
                    type="submit"
                    disabled={processing}
                    className="mt-1 md:justify-self-end"
                >
                    {action}
                </Button>

                {/* Last, so that opening the form focuses its first field. */}
                <Button
                    type="button"
                    variant="ghost"
                    size="icon"
                    aria-label="Close"
                    onClick={() => onOpenChange(false)}
                    className="absolute top-4 right-2.5 text-muted-foreground md:top-3.5 md:right-3.5"
                >
                    <X />
                </Button>
            </form>
        </SheetDialog>
    );
}
