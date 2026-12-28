<?php

namespace App\Models;

use App\Actions\AddPerson;
use App\Enums\FirstDayOfWeek;
use App\Enums\PersonColour;
use Carbon\CarbonImmutable;
use Closure;
use Database\Factories\FamilyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use LogicException;

/**
 * The one family this installation belongs to. Its details are empty until the second step of setup is saved.
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $timezone
 * @property FirstDayOfWeek|null $first_day_of_week
 * @property list<array{id: string, name: string, role: string, email: string|null, colour: string}>|null $people_to_add Null outside the third step of setup.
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
     * Change the family, one request at a time. Writing first takes the write lock, so what is read after it can't be out of date.
     *
     * @template TResult
     *
     * @param  Closure(self): TResult  $change
     * @return TResult
     */
    public static function change(Closure $change): mixed
    {
        return DB::transaction(function () use ($change): mixed {
            self::query()->whereKey(self::ONLY_ID)->update(['updated_at' => now()]);

            $family = self::current();
            $result = $change($family);
            $family->save();

            return $result;
        });
    }

    /**
     * Whether the third step of setup has been reached and not finished.
     */
    public function isAddingPeople(): bool
    {
        return $this->people_to_add !== null;
    }

    /**
     * List someone to add when setup is finished, in the first free colour. Does nothing if it has just been finished.
     *
     * @param  array{name: string, role: string, email?: string}  $details
     *
     * @throws ValidationException when the email address or the last colour has just been taken
     */
    public function listPerson(array $details): void
    {
        if ($this->people_to_add === null) {
            return;
        }

        $email = $details['email'] ?? null;

        if ($email !== null && in_array($email, array_column($this->people_to_add, 'email'), true)) {
            throw ValidationException::withMessages(['email' => AddPerson::emailTaken()]);
        }

        $colour = PersonColour::firstFree($this->takenColours())
            ?? throw ValidationException::withMessages(['colour' => AddPerson::familyFull()]);

        $this->people_to_add = [...$this->people_to_add, [
            // Colours are used again, so they can't tell people apart.
            'id' => (string) Str::uuid(),
            'name' => $details['name'],
            'role' => $details['role'],
            'email' => $email,
            'colour' => $colour->value,
        ]];
    }

    /**
     * Take someone off the list.
     */
    public function unlistPerson(string $id): void
    {
        if ($this->people_to_add !== null) {
            $this->people_to_add = array_values(array_filter($this->people_to_add, fn (array $person): bool => $person['id'] !== $id));
        }
    }

    /**
     * The colours of the people in the family and on the list.
     *
     * @return list<string>
     */
    public function takenColours(): array
    {
        return [...Person::takenColours(), ...array_column($this->people_to_add ?? [], 'colour')];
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
            'people_to_add' => 'array',
        ];
    }
}
