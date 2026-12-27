import { Link } from '@inertiajs/react';
import {
    SidebarGroup,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { useCurrentUrl } from '@/hooks/use-current-url';
import { pages } from '@/lib/navigation';
import { cn } from '@/lib/utils';
import type { NavItem } from '@/types';

export function NavMain() {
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

            {[pages.lists, pages.family].map((page) => (
                <SidebarGroup
                    key={page.title}
                    className="px-2.5 pt-4.25 pb-0 group-data-[collapsible=icon]:pt-px"
                >
                    <h2>
                        <PageLink page={page} isHeading />
                    </h2>
                </SidebarGroup>
            ))}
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
