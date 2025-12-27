<?php

namespace TimeZHero\EnhancedEnums\Tests\Fixtures;

use TimeZHero\EnhancedEnums\Enums\Traits\Enhancement;

/**
 * An enum with only a single case for edge case testing.
 */
enum SingleCaseEnum: string
{
    use Enhancement;

    case Only = 'only';
}
