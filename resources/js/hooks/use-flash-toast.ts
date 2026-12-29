import { router } from '@inertiajs/react';
import { useEffect } from 'react';
import { toast } from 'sonner';
import { copyInviteLink } from '@/lib/copy-invite-link';
import type { FlashToast } from '@/types/ui';

export function useFlashToast(): void {
    useEffect(() => {
        return router.on('flash', (event) => {
            const flash = (event as CustomEvent).detail?.flash;
            const data = flash?.toast as FlashToast | undefined;

            if (!data) {
                return;
            }

            const { type, message, inviteLink } = data;

            toast[type](
                message,
                inviteLink === undefined
                    ? undefined
                    : {
                          action: {
                              label: 'Copy link',
                              onClick: () => void copyInviteLink(inviteLink),
                          },
                          // Only one at a time, so that a link that has been replaced is never offered.
                          id: 'invite-link',
                          // Long enough to use. The link is also in the person's menu.
                          duration: 10_000,
                          classNames: { actionButton: 'max-md:h-11!' },
                      },
            );
        });
    }, []);
}
