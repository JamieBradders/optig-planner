<?php

namespace App\Actions;

use App\Enums\EmailFailure;
use App\Mail\EmailDelivery;
use App\Mail\InviteMail;
use App\Models\Invite;
use App\Models\Person;
use Illuminate\Support\Facades\Mail;

class EmailInvites
{
    /**
     * Email someone the link in their invite. Not for use in a transaction, where everyone else would wait for the mail server too.
     *
     * @return EmailFailure|null Why it was not sent, or null if it was
     */
    public function send(Invite $invite): ?EmailFailure
    {
        return EmailDelivery::attempt(fn () => Mail::to($invite->email)->send(new InviteMail($invite)));
    }

    /**
     * Email several people the links in their invites. Someone is waiting, so once the mail server has failed, or has taken as long as
     * one answer may, nobody else is emailed.
     *
     * @param  list<Person>  $people
     * @return list<int> The ids of the people who were emailed
     */
    public function sendAll(array $people): array
    {
        $giveUpAt = microtime(true) + config('mail.mailers.smtp.timeout');
        $emailed = [];

        foreach ($people as $person) {
            if ($person->invite === null) {
                continue;
            }

            if (microtime(true) > $giveUpAt) {
                break;
            }

            $failure = $this->send($person->invite);

            if ($failure === null) {
                $emailed[] = $person->id;
            } elseif (! $failure->isAboutOneEmail()) {
                break;
            }
        }

        return $emailed;
    }
}
