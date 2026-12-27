import * as DialogPrimitive from '@radix-ui/react-dialog';
import type { ComponentProps, RefObject } from 'react';
import { useEffect, useRef } from 'react';
import { cn } from '@/lib/utils';

/**
 * A dialog on a desktop and a sheet from the bottom on a phone. Forms and confirmations are built on it.
 */
export function SheetDialog({
    open,
    onOpenChange,
    initialFocus,
    returnFocusTo,
    className,
    children,
    ...props
}: {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    /** What to focus on opening. Otherwise it is the first control. */
    initialFocus?: RefObject<HTMLElement | null>;
    /** What to focus on closing. Otherwise it is whatever had focus on opening, which is wrong for an item of a menu. */
    returnFocusTo?: RefObject<HTMLElement | null>;
} & ComponentProps<typeof DialogPrimitive.Content>) {
    const openedFrom = useRef<HTMLElement | null>(null);
    const lastPressed = useRef<HTMLElement | null>(null);

    // Safari doesn't focus a button when it's clicked, so remember which one was.
    useEffect(() => {
        if (open) {
            return;
        }

        const remember = ({ target }: PointerEvent): void => {
            lastPressed.current =
                target instanceof Element
                    ? target.closest<HTMLElement>('button, a')
                    : null;
        };

        document.addEventListener('pointerdown', remember, true);

        return () =>
            document.removeEventListener('pointerdown', remember, true);
    }, [open]);

    return (
        <DialogPrimitive.Root open={open} onOpenChange={onOpenChange}>
            <DialogPrimitive.Portal>
                <DialogPrimitive.Overlay className="fixed inset-0 z-50 flex items-end bg-scrim duration-200 data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:animate-in data-[state=open]:fade-in-0 md:items-start md:justify-center md:overflow-y-auto md:px-5 md:py-18">
                    <DialogPrimitive.Content
                        {...props}
                        onOpenAutoFocus={(event) => {
                            openedFrom.current =
                                document.activeElement === document.body
                                    ? lastPressed.current
                                    : (document.activeElement as HTMLElement | null);

                            if (initialFocus?.current) {
                                event.preventDefault();
                                initialFocus.current.focus();
                            }
                        }}
                        onCloseAutoFocus={(event) => {
                            event.preventDefault();
                            (
                                returnFocusTo?.current ?? openedFrom.current
                            )?.focus();
                        }}
                        onPointerDownOutside={(event) => {
                            const { target, offsetX } =
                                event.detail.originalEvent;

                            // Dragging the scroll bar beside a long form shouldn't close it.
                            if (
                                target instanceof HTMLElement &&
                                offsetX > target.clientWidth
                            ) {
                                event.preventDefault();
                            }
                        }}
                        className={cn(
                            'relative max-h-[calc(100dvh-44px)] w-full overflow-y-auto rounded-t-2xl bg-background px-5 pt-4 pb-7 duration-200 focus:outline-none max-md:data-[state=closed]:animate-out max-md:data-[state=closed]:slide-out-to-bottom max-md:data-[state=open]:animate-in max-md:data-[state=open]:slide-in-from-bottom md:max-h-none md:rounded-xl md:px-6 md:pt-3.5 md:pb-5 md:shadow-dialog',
                            className,
                        )}
                    >
                        {children}
                    </DialogPrimitive.Content>
                </DialogPrimitive.Overlay>
            </DialogPrimitive.Portal>
        </DialogPrimitive.Root>
    );
}

export function SheetDialogTitle({
    className,
    ...props
}: ComponentProps<typeof DialogPrimitive.Title>) {
    return (
        <DialogPrimitive.Title
            className={cn(
                'text-[19px] leading-[1.35] font-semibold tracking-[-0.015em] wrap-anywhere',
                className,
            )}
            {...props}
        />
    );
}
