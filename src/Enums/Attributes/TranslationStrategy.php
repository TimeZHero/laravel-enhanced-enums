<?php

declare(strict_types=1);

namespace TimeZHero\EnhancedEnums\Enums\Attributes;

use Attribute;
use TimeZHero\EnhancedEnums\Enums\Translation;

#[Attribute(Attribute::TARGET_CLASS)]
final readonly class TranslationStrategy
{
    public function __construct(
        public Translation $strategy = Translation::Keys,
    ) {}
}
