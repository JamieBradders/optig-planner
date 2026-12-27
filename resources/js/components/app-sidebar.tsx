import { Link } from '@inertiajs/react';
import { BookOpen } from 'lucide-react';
import AppLogo from '@/components/app-logo';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    useSidebar,
} from '@/components/ui/sidebar';
import { documentationUrl } from '@/lib/links';
import { today } from '@/routes';

export function AppSidebar() {
    const { isMobile } = useSidebar();

    // Phones have the tab bar. Without this, the keyboard shortcut would open the sidebar over the page.
    if (isMobile) {
        return null;
    }

    return (
        <Sidebar collapsible="icon">
            <SidebarHeader className="px-2.5 pt-4 pb-0">
                <Link
                    href={today()}
                    className="flex rounded-md px-2 py-0.5 group-data-[collapsible=icon]:justify-center group-data-[collapsible=icon]:px-0"
                >
                    <AppLogo />
                </Link>
            </SidebarHeader>

            <SidebarContent className="py-4.5">
                <NavMain />
            </SidebarContent>

            <SidebarFooter className="gap-1.75 px-2.5 pt-2 pb-3">
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton asChild tooltip="Documentation">
                            <a
                                href={documentationUrl}
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <BookOpen
                                    aria-hidden="true"
                                    className="text-muted-foreground"
                                />
                                <span>Documentation</span>
                            </a>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
