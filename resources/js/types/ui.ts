import type { ReactNode } from 'react';
import type { BreadcrumbItem } from '@/types/navigation';

export type AppLayoutProps = {
    children: ReactNode;
    title?: string;
    /** The column a large title lines up with on a desktop. Leave out for a small title beside the sidebar's button. */
    titleWidth?: 'list' | 'family';
    /** A button at the end of the title's row. */
    action?: ReactNode;
    breadcrumbs?: BreadcrumbItem[];
};

export type FlashToast = {
    type: 'success' | 'info' | 'warning' | 'error';
    message: string;
};

export type AuthLayoutProps = {
    children?: ReactNode;
    name?: string;
    title?: string;
    description?: string;
};
