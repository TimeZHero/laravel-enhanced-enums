<?php

namespace TimeZHero\EnhancedEnums\Tests\Fixtures;

use TimeZHero\EnhancedEnums\Enums\Traits\Enhancement;

/**
 * An integer-backed enum with multi-digit values for testing natural sort order.
 */
enum MultiDigitIntegerEnum: int
{
    use Enhancement;

    case One = 1;
    case Two = 2;
    case Ten = 10;
    case Twenty = 20;
    case Hundred = 100;
}
