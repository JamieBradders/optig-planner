import { router } from '@inertiajs/react';
import { Ellipsis } from 'lucide-react';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { copyInviteLink } from '@/lib/copy-invite-link';
import type { Person } from '@/lib/people';
import { renew } from '@/routes/people/invite';

/** What an adult can do with the invite of someone who hasn't joined yet. */
export function InviteMenu({ person, link }: { person: Person; link: string }) {
    return (
        <DropdownMenu>
            <DropdownMenuTrigger asChild>
                <Button
                    variant="ghost"
                    size="icon"
                    aria-label={`Actions for ${person.name}`}
                    className="shrink-0 text-muted-foreground"
                >
                    <Ellipsis />
                </Button>
            </DropdownMenuTrigger>
            <DropdownMenuContent align="end" className="min-w-52.5">
                <DropdownMenuItem onSelect={() => void copyInviteLink(link)}>
                    Copy invite link
                </DropdownMenuItem>
                <DropdownMenuItem
                    onSelect={() =>
                        router.visit(renew(person.id), {
                            preserveScroll: true,
                            // Pages fetched ahead of time still have the old link.
                            onSuccess: () => router.flushAll(),
                        })
                    }
                >
                    Send invite again
                </DropdownMenuItem>
            </DropdownMenuContent>
        </DropdownMenu>
    );
}
