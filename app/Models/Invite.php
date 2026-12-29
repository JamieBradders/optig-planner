<?php

namespace App\Models;

use App\Exceptions\InviteDoesNotWork;
use Carbon\CarbonImmutable;
use Database\Factories\InviteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * An offer for a person in the family to create their account. It is kept once it has been used.
 *
 * @property int $id
 * @property int $person_id
 * @property int $sender_id
 * @property string $email Stored in lowercase, as accounts are.
 * @property string $token_hash
 * @property string $token The secret in the link, encrypted in the database.
 * @property CarbonImmutable $expires_at
 * @property CarbonImmutable|null $used_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Person $person
 * @property-read Person $sender
 */
#[Fillable(['email'])]
#[Hidden(['token', 'token_hash'])]
class Invite extends Model
{
    /** @use HasFactory<InviteFactory> */
    use HasFactory;

    /**
     * How long an invite can be used for after it is sent or renewed.
     */
    public const DAYS_VALID = 7;

    /**
     * The invite that a link's token belongs to.
     *
     * @throws InviteDoesNotWork when it has expired, been used or been replaced
     */
    public static function findWorking(string $token): self
    {
        return self::query()->working()->where('token_hash', self::hash($token))->first() ?? throw new InviteDoesNotWork;
    }

    /**
     * Give the invite a new link, sent by this person, and its 7 days. Any earlier link stops working once this is saved.
     */
    public function issueFrom(Person $sender): static
    {
        $this->token = Str::random(48);
        $this->token_hash = self::hash($this->token);
        $this->expires_at = CarbonImmutable::now()->addDays(self::DAYS_VALID);
        $this->sender()->associate($sender);

        return $this;
    }

    /**
     * Replace the link and restart the 7 days, unless the person joins first.
     *
     * @return bool Whether it was renewed
     */
    public function renewFrom(Person $sender): bool
    {
        $this->issueFrom($sender);

        return self::query()->whereKey($this->getKey())->unused()->update($this->getDirty()) === 1;
    }

    /**
     * The link that the invited person opens.
     */
    public function url(): string
    {
        return route('invite', $this->token);
    }

    /**
     * Whether its 7 days have run out.
     */
    public function isExpired(): bool
    {
        return $this->expires_at->lessThanOrEqualTo(now());
    }

    /**
     * What a token is looked up by. Tokens are long and random, so they need no salt.
     */
    public static function hash(string $token): string
    {
        return hash('sha256', $token);
    }

    /**
     * Only the invites that haven't been used, including those that have expired.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function unused(Builder $query): void
    {
        $query->whereNull('used_at');
    }

    /**
     * Only the invites that someone can still join with.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function working(Builder $query): void
    {
        $query->unused()->where('expires_at', '>', now());
    }

    /**
     * Who it is for.
     *
     * @return BelongsTo<Person, $this>
     */
    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    /**
     * The adult who sent it, or who last renewed it.
     *
     * @return BelongsTo<Person, $this>
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'token' => 'encrypted',
            'expires_at' => 'immutable_datetime',
            'used_at' => 'immutable_datetime',
        ];
    }
}
