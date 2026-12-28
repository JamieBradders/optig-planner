<?php

namespace App\Enums;

/**
 * The days a family's week can start on, in the order they are offered. They match FIRST_DAYS in resources/js/pages/setup/family.tsx.
 */
enum FirstDayOfWeek: string
{
    case Monday = 'monday';
    case Saturday = 'saturday';
    case Sunday = 'sunday';
}
