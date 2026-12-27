import { Calendar, CircleCheck, List, Repeat, Users } from 'lucide-react';
import { calendar, chores, family, lists, today } from '@/routes';
import type { NavItem } from '@/types';

/** The pages in the phone's tabs and the desktop's sidebar, in the design's order. */
export const pages = {
    today: { title: 'Today', href: today(), icon: CircleCheck },
    calendar: { title: 'Calendar', href: calendar(), icon: Calendar },
    chores: { title: 'Chores', href: chores(), icon: Repeat },
    lists: { title: 'Lists', href: lists(), icon: List },
    family: { title: 'Family', href: family(), icon: Users },
} satisfies Record<string, NavItem>;
