import { toast } from 'sonner';
import { copyText } from '@/lib/copy-text';

/** Copy the link in someone's invite, and say whether that worked. */
export async function copyInviteLink(link: string): Promise<void> {
    if (await copyText(link)) {
        toast.success('Invite link copied.');
    } else {
        toast.error('The invite link could not be copied.');
    }
}
