<?php

namespace TimeZHero\EnhancedEnums\Tests\Fixtures;

use Illuminate\Support\Collection;

/**
 * A custom collection class for testing the CollectedBy attribute.
 */
class CustomEnumCollection extends Collection
{
    /**
     * Get all active cases (custom method for testing).
     */
    public function active(): static
    {
        return $this->filter(fn ($case) => $case->value === 'active' || $case->value === 1);
    }

    /**
     * Identify this as a custom collection for assertions.
     */
    public function isCustomCollection(): bool
    {
        return true;
    }
}
