import { Avatar, AvatarFallback } from '@/components/ui/avatar';
import { useInitials } from '@/hooks/use-initials';
import { cn } from '@/lib/utils';

/**
 * An account's initials in a grey circle, hidden from screen readers, so put the name beside it. Size it, and its text, through
 * className.
 */
export function UserAvatar({
    name,
    className,
}: {
    name: string;
    className?: string;
}) {
    const getInitials = useInitials();

    return (
        <Avatar aria-hidden="true" className={cn('size-8', className)}>
            <AvatarFallback className="bg-today text-text-soft">
                {getInitials(name)}
            </AvatarFallback>
        </Avatar>
    );
}
