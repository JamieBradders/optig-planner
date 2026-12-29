import { usePage } from '@inertiajs/react';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    useSidebar,
} from '@/components/ui/sidebar';
import { PersonAvatar } from '@/components/person-avatar';
import { UserAvatar } from '@/components/user-avatar';
import { UserMenuContent } from '@/components/user-menu-content';
import { initialsOf } from '@/lib/people';

export function NavUser() {
    const { auth, people } = usePage().props;
    const { state } = useSidebar();

    if (!auth.user) {
        return null;
    }

    const person = people.find(({ id }) => id === auth.personId);

    return (
        <SidebarMenu>
            <SidebarMenuItem>
                <DropdownMenu>
                    <DropdownMenuTrigger asChild>
                        <SidebarMenuButton
                            className="h-10 font-medium group-data-[collapsible=icon]:p-1! data-[state=open]:bg-sidebar-accent"
                            data-test="sidebar-menu-button"
                        >
                            {person ? (
                                <PersonAvatar
                                    initials={initialsOf(person, people)}
                                    colour={person.colour}
                                    className="size-6 text-[10px]"
                                />
                            ) : (
                                <UserAvatar
                                    name={auth.user.name}
                                    className="size-6 text-[10px]"
                                />
                            )}
                            <span>{auth.user.name}</span>
                        </SidebarMenuButton>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent
                        className="w-(--radix-dropdown-menu-trigger-width) min-w-56 rounded-lg"
                        align="end"
                        side={state === 'collapsed' ? 'right' : 'top'}
                    >
                        <UserMenuContent user={auth.user} />
                    </DropdownMenuContent>
                </DropdownMenu>
            </SidebarMenuItem>
        </SidebarMenu>
    );
}
