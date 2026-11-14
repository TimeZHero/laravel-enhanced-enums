<?php

declare(strict_types=1);

namespace TimeZHero\EnhancedEnums\Tests\Fixtures;

use TimeZHero\EnhancedEnums\Enums\Traits\Enhancement;

/**
 * An integer-backed enum with zero as a valid value for edge case testing.
 */
enum IntegerEnumWithZero: int
{
    use Enhancement;

    case None = 0;
    case One = 1;
    case Two = 2;
}
