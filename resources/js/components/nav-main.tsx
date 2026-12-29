import { Link, usePage } from '@inertiajs/react';
import { Plus } from 'lucide-react';
import { AddPersonDialog } from '@/components/add-person-dialog';
import { PersonAvatar } from '@/components/person-avatar';
import { Button } from '@/components/ui/button';
import {
    SidebarGroup,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { useCurrentUrl } from '@/hooks/use-current-url';
import { pages } from '@/lib/navigation';
import { initialsOf } from '@/lib/people';
import { cn } from '@/lib/utils';
import type { NavItem } from '@/types';

const headedGroupClass =
    'px-2.5 pt-4.25 pb-0 group-data-[collapsible=icon]:pt-px';

export function NavMain() {
    const { people } = usePage().props;

    return (
        <nav aria-label="Main">
            <SidebarGroup className="px-2.5 py-0">
                <SidebarMenu>
                    {[pages.today, pages.calendar, pages.chores].map((page) => (
                        <SidebarMenuItem key={page.title}>
                            <PageLink page={page} />
                        </SidebarMenuItem>
                    ))}
                </SidebarMenu>
            </SidebarGroup>

            <SidebarGroup className={headedGroupClass}>
                <h2>
                    <PageLink page={pages.lists} isHeading />
                </h2>
            </SidebarGroup>

            <SidebarGroup className={headedGroupClass}>
                <div className="flex items-center gap-1">
                    <h2 className="min-w-0 flex-1">
                        <PageLink page={pages.family} isHeading />
                    </h2>
                    <AddPersonDialog>
                        {(open) => (
                            <Button
                                variant="ghost"
                                size="icon"
                                aria-label="Add a family member"
                                onClick={open}
                                className="size-7 text-muted-foreground group-data-[collapsible=icon]:hidden md:size-7"
                            >
                                <Plus />
                            </Button>
                        )}
                    </AddPersonDialog>
                </div>
                <ul
                    aria-label="People in the family"
                    className="mt-px grid gap-px group-data-[collapsible=icon]:hidden"
                >
                    {people.map((person) => (
                        <li
                            key={person.id}
                            className="flex min-h-8.5 items-center gap-2.25 px-2"
                        >
                            <PersonAvatar
                                initials={initialsOf(person, people)}
                                colour={person.colour}
                                isInvited={person.isInvited}
                                className="-ml-0.75 size-5.5 text-[10px]"
                            />
                            <span className="min-w-0 truncate">
                                {person.name}
                            </span>
                        </li>
                    ))}
                </ul>
            </SidebarGroup>
        </nav>
    );
}

/** A heading is small and has no icon, until the sidebar is collapsed and it becomes an icon like the rest. */
function PageLink({
    page: { title, href, icon: Icon },
    isHeading = false,
}: {
    page: NavItem;
    isHeading?: boolean;
}) {
    const { isCurrentUrl } = useCurrentUrl();
    const isActive = isCurrentUrl(href);

    return (
        <SidebarMenuButton
            asChild
            isActive={isActive}
            tooltip={title}
            className={cn(
                isHeading &&
                    'h-7 text-xs font-medium text-muted-foreground data-[active=true]:text-foreground',
            )}
        >
            <Link
                href={href}
                prefetch
                aria-current={isActive ? 'page' : undefined}
            >
                {Icon && (
                    <Icon
                        aria-hidden="true"
                        className={cn(
                            'text-muted-foreground',
                            isHeading &&
                                'hidden group-data-[collapsible=icon]:block',
                        )}
                    />
                )}
                <span>{title}</span>
            </Link>
        </SidebarMenuButton>
    );
}
