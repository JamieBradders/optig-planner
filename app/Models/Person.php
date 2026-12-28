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
