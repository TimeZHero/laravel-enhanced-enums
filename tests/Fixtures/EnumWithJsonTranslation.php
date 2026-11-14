<?php

declare(strict_types=1);

namespace TimeZHero\EnhancedEnums\Tests\Fixtures;

use TimeZHero\EnhancedEnums\Enums\Attributes\TranslationStrategy;
use TimeZHero\EnhancedEnums\Enums\Traits\Enhancement;
use TimeZHero\EnhancedEnums\Enums\Translation;

#[TranslationStrategy(Translation::Json)]
enum EnumWithJsonTranslation: string
{
    use Enhancement;

    case Active = 'Active Status';
    case Inactive = 'Inactive Status';
    case Untranslated = 'Untranslated Status';
    case WholeGroup = 'enums';
}
