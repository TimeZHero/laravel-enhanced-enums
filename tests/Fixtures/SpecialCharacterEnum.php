<?php

declare(strict_types=1);

namespace TimeZHero\EnhancedEnums\Tests\Fixtures;

use TimeZHero\EnhancedEnums\Enums\Traits\Enhancement;

/**
 * An enum with special characters in values for edge case testing.
 */
enum SpecialCharacterEnum: string
{
    use Enhancement;

    case WithSpace = 'has space';
    case WithDash = 'has-dash';
    case WithUnderscore = 'has_underscore';
    case WithDot = 'has.dot';
    case WithNumber = 'value123';
    case NumericString = '123';
}
