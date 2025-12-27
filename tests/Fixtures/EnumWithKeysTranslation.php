<?php

namespace TimeZHero\EnhancedEnums\Tests\Fixtures;

use TimeZHero\EnhancedEnums\Enums\Attributes\TranslationStrategy;
use TimeZHero\EnhancedEnums\Enums\Traits\Enhancement;

/**
 * An enum explicitly using keys translation strategy.
 */
#[TranslationStrategy(TranslationStrategy::KEYS)]
enum EnumWithKeysTranslation: string
{
    use Enhancement;

    case Active = 'active';
    case Inactive = 'inactive';
}
