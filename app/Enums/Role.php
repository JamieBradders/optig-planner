<?php

namespace App\Enums;

/**
 * What a person is allowed to do. It describes permission, not age.
 */
enum Role: string
{
    case Adult = 'adult';
    case Teenager = 'teenager';
    case Child = 'child';
}
