<?php

declare(strict_types=1);

namespace TimeZHero\EnhancedEnums\Tests\Fixtures;

use TimeZHero\EnhancedEnums\Enums\Attributes\CollectedBy;
use TimeZHero\EnhancedEnums\Enums\Traits\Enhancement;

/**
 * An enum using a custom collection class via the CollectedBy attribute.
 */
#[CollectedBy(CustomEnumCollection::class)]
enum EnumWithCustomCollection: string
{
    use Enhancement;

    case Active = 'active';
    case Inactive = 'inactive';
    case Pending = 'pending';
}
