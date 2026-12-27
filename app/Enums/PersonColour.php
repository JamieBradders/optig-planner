<?php

namespace App\Enums;

/**
 * The colours a person can have, in the order they are offered. The names match PERSON_COLOURS in resources/js/lib/people.ts.
 */
enum PersonColour: string
{
    case Sky = 'sky';
    case Indigo = 'indigo';
    case Purple = 'purple';
    case Pink = 'pink';
    case Red = 'red';
    case Orange = 'orange';
    case Yellow = 'yellow';
    case Brown = 'brown';
    case SkyDeep = 'sky-deep';
    case IndigoDeep = 'indigo-deep';
    case PurpleDeep = 'purple-deep';
    case PinkDeep = 'pink-deep';
    case RedDeep = 'red-deep';
    case OrangeDeep = 'orange-deep';
    case YellowDeep = 'yellow-deep';
    case BrownDeep = 'brown-deep';
}
