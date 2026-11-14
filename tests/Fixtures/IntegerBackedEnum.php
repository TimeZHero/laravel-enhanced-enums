<?php

declare(strict_types=1);

namespace TimeZHero\EnhancedEnums\Tests\Fixtures;

use TimeZHero\EnhancedEnums\Enums\Traits\Enhancement;

/**
 * An integer-backed enum for testing Enhancement trait with numeric values.
 */
enum IntegerBackedEnum: int
{
    use Enhancement;

    case Low = 1;
    case Medium = 2;
    case High = 3;
    case Critical = 4;
}
