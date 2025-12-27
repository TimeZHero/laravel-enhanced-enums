<?php

namespace TimeZHero\EnhancedEnums\Tests\Fixtures;

use TimeZHero\EnhancedEnums\Enums\Attributes\TranslationStrategy;
use TimeZHero\EnhancedEnums\Enums\Traits\Enhancement;

/**
 * An enum using JSON translation strategy.
 */
#[TranslationStrategy(TranslationStrategy::JSON)]
enum EnumWithJsonTranslation: string
{
    use Enhancement;

    case Active = 'Active Status';
    case Inactive = 'Inactive Status';
}
