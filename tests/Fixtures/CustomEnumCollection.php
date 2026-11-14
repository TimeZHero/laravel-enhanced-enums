<?php

declare(strict_types=1);

namespace TimeZHero\EnhancedEnums\Tests\Fixtures;

use Illuminate\Support\Collection;

class CustomEnumCollection extends Collection
{
    public function active(): static
    {
        return $this->filter(fn (EnumWithCustomCollection $case): bool => $case->is(EnumWithCustomCollection::Active));
    }
}
