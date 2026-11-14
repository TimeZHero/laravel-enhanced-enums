<?php

declare(strict_types=1);

namespace TimeZHero\EnhancedEnums\Tests\Fixtures;

use TimeZHero\EnhancedEnums\Enums\Traits\Enhancement;

/**
 * A simple string-backed enum for testing basic Enhancement trait functionality.
 */
enum StringBackedEnum: string
{
    use Enhancement;

    case Active = 'active';
    case Inactive = 'inactive';
    case Pending = 'pending';
    case Archived = 'archived';
}
