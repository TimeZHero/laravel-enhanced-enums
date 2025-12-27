<?php

namespace TimeZHero\EnhancedEnums\Enums\Attributes;

use Attribute;

/**
 * Specifies the translation strategy for enum labels.
 *
 * - 'keys': Looks for translations at enums.{snake_case_class}.{value} (default)
 * - 'json': Uses JSON translations directly with __($this->value)
 *
 * @example
 * ```php
 * // Uses key-based translations (default)
 * #[TranslationStrategy('keys')]
 * enum Status: string
 * {
 *     use Enhancement;
 *     case Active = 'active'; // Translates via __('enums.status.active')
 * }
 *
 * // Uses JSON translations
 * #[TranslationStrategy('json')]
 * enum Status: string
 * {
 *     use Enhancement;
 *     case Active = 'Active'; // Translates via __('Active')
 * }
 * ```
 */
#[Attribute(Attribute::TARGET_CLASS)]
final class TranslationStrategy
{
    public const KEYS = 'keys';

    public const JSON = 'json';

    /**
     * @param  'keys'|'json'  $strategy  The translation strategy to use.
     */
    public function __construct(
        public readonly string $strategy = self::KEYS,
    ) {}
}
