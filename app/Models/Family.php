<?php

namespace App\Models;

use App\Enums\FirstDayOfWeek;
use Carbon\CarbonImmutable;
use Database\Factories\FamilyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use LogicException;

/**
 * The one family this installation belongs to. Its details are empty until the second step of setup is saved.
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $timezone
 * @property FirstDayOfWeek|null $first_day_of_week
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'timezone', 'first_day_of_week'])]
class Family extends Model
{
    /** @use HasFactory<FamilyFactory> */
    use HasFactory;

    /**
     * The key of the only row there can be, so that the database refuses a second family.
     */
    public const ONLY_ID = 1;

    /**
     * The family this installation belongs to.
     */
    public static function current(): self
    {
        return self::query()->findOrFail(self::ONLY_ID);
    }

    /**
     * The date it is now where the family lives. Everything that depends on "today" asks here, never the server's clock.
     *
     * @throws LogicException when the family has no time zone yet
     */
    public function today(): CarbonImmutable
    {
        if ($this->timezone === null) {
            throw new LogicException('The family has no time zone until the second step of setup is saved.');
        }

        return CarbonImmutable::now($this->timezone)->startOfDay();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'first_day_of_week' => FirstDayOfWeek::class,
        ];
    }
}
