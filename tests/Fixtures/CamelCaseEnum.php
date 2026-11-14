<?php

declare(strict_types=1);

namespace TimeZHero\EnhancedEnums\Tests\Fixtures;

use TimeZHero\EnhancedEnums\Enums\Traits\Enhancement;

/**
 * An enum with CamelCase name to test snake_case conversion in translations.
 */
enum CamelCaseEnum: string
{
    use Enhancement;

    case FirstOption = 'first';
    case SecondOption = 'second';
}
