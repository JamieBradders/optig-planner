import { Breadcrumbs } from '@/components/breadcrumbs';
import { SidebarTrigger } from '@/components/ui/sidebar';
import { cn } from '@/lib/utils';
import type { AppLayoutProps } from '@/types';

const titleWidths = { list: 'md:max-w-170', family: 'md:max-w-190' };

/**
 * The top of a page. On a desktop, a title with a width is larger and sits below the sidebar's button, in line with a column of that
 * width.
 */
export function AppSidebarHeader({
    title,
    titleWidth,
    action,
    breadcrumbs = [],
}: Omit<AppLayoutProps, 'children'>) {
    return (
        <header
            className={cn(
                'flex shrink-0 items-center gap-2 px-5 pt-4.5 pb-3 md:px-8 md:pt-6 md:pb-4.5',
                titleWidth && 'md:flex-col md:items-start md:gap-4',
            )}
        >
            <SidebarTrigger className="-ml-2 size-8 shrink-0 text-muted-foreground max-md:hidden" />

            {title === undefined ? (
                <Breadcrumbs breadcrumbs={breadcrumbs} />
            ) : (
                <div
                    className={cn(
                        'flex min-w-0 flex-1 items-center gap-3',
                        titleWidth && titleWidths[titleWidth],
                        titleWidth && 'md:mx-auto md:w-full',
                    )}
                >
                    <h1
                        className={cn(
                            'flex min-h-11 min-w-0 flex-1 items-center text-[22px] leading-[1.3] font-semibold tracking-[-0.02em] wrap-anywhere md:min-h-0',
                            titleWidth &&
                                'md:text-[34px] md:leading-[1.2] md:font-bold md:tracking-[-0.03em]',
                        )}
                    >
                        {title}
                    </h1>
                    {action}
                </div>
            )}
        </header>
    );
}
