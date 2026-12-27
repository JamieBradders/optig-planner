import { Check } from 'lucide-react';
import type { Colour } from '@/lib/people';
import { cn } from '@/lib/utils';

/**
 * How much of someone's list is done, as a bar in their colour with the count beside it.
 */
export function ProgressBar({
    done,
    total,
    colour,
    className,
}: {
    done: number;
    total: number;
    colour: Colour;
    className?: string;
}) {
    const isAllDone = total > 0 && done >= total;

    return (
        <span
            data-colour={colour}
            className={cn('flex items-center gap-2', className)}
        >
            <span
                aria-hidden="true"
                className="h-1.25 flex-1 overflow-hidden rounded-full bg-person-track"
            >
                <span
                    className="block h-full rounded-full bg-person-dot"
                    style={{
                        width: `${total > 0 ? (done / total) * 100 : 0}%`,
                    }}
                />
            </span>
            <span className="flex items-center gap-1 text-[13px] text-muted-foreground">
                {isAllDone && <Check aria-hidden="true" className="size-3.5" />}
                {isAllDone ? 'All done' : `${done} of ${total}`}
            </span>
        </span>
    );
}
