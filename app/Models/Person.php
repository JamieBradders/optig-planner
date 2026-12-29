<?php

namespace App\Models;

use App\Enums\PersonColour;
use App\Enums\Role;
use Carbon\CarbonImmutable;
use Database\Factories\PersonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * Someone in the family. They may have no account.
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $name
 * @property Role $role
 * @property PersonColour|null $colour
 * @property CarbonImmutable|null $birthday
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User|null $user
 * @property-read Invite|null $invite
 */
#[Fillable(['name', 'role', 'colour', 'birthday'])]
class Person extends Model
{
    /** @use HasFactory<PersonFactory> */
    use HasFactory;

    /**
     * The account they sign in with.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The invite they haven't used yet, which may have expired.
     *
     * @return HasOne<Invite, $this>
     */
    public function invite(): HasOne
    {
        return $this->hasOne(Invite::class)->unused();
    }

    /**
     * The colours that people in the family have.
     *
     * @return list<string>
     */
    public static function takenColours(): array
    {
        return array_values(self::query()->whereNotNull('colour')->toBase()->pluck('colour')->all());
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'role' => Role::class,
            'colour' => PersonColour::class,
            'birthday' => 'immutable_date',
        ];
    }
}
