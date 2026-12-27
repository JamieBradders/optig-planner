import { Description } from '@radix-ui/react-dialog';
import type { ReactNode, RefObject } from 'react';
import { useRef } from 'react';
import { SheetDialog, SheetDialogTitle } from '@/components/sheet-dialog';
import { Button } from '@/components/ui/button';

/**
 * Asks before something that can't be undone, or that affects other people. Cancel has focus first, and the other button repeats the
 * action's name. Any choices the action needs go in `children`.
 */
export function ConfirmDialog({
    open,
    onOpenChange,
    title,
    description,
    action,
    onConfirm,
    processing = false,
    returnFocusTo,
    children,
}: {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    title: string;
    description: ReactNode;
    action: string;
    onConfirm: () => void;
    processing?: boolean;
    /** What to focus on closing. Needed when it was opened from a menu. */
    returnFocusTo?: RefObject<HTMLElement | null>;
    children?: ReactNode;
}) {
    const cancelRef = useRef<HTMLButtonElement>(null);

    return (
        <SheetDialog
            role="alertdialog"
            open={open}
            onOpenChange={onOpenChange}
            initialFocus={cancelRef}
            returnFocusTo={returnFocusTo}
            className="pt-6 md:max-w-[420px] md:p-6"
        >
            <SheetDialogTitle>{title}</SheetDialogTitle>
            <Description className="mt-2 wrap-anywhere text-text-soft">
                {description}
            </Description>

            {children && <div className="mt-4">{children}</div>}

            <div className="mt-5 flex flex-wrap justify-end gap-1.5">
                <Button
                    ref={cancelRef}
                    type="button"
                    variant="ghost"
                    onClick={() => onOpenChange(false)}
                >
                    Cancel
                </Button>
                <Button
                    type="button"
                    variant="destructive"
                    disabled={processing}
                    onClick={onConfirm}
                    className="h-auto min-h-11 max-w-full py-1.5 wrap-anywhere whitespace-normal md:h-auto md:min-h-8"
                >
                    {action}
                </Button>
            </div>
        </SheetDialog>
    );
}
