<?php

namespace TimeZHero\EnhancedEnums\Enums\Attributes;

use Attribute;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Specifies a custom collection class to use when collecting enum cases.
 *
 * The collection class must extend Illuminate\Support\Collection.
 *
 * @example
 * ```php
 * #[CollectedBy(MyCustomCollection::class)]
 * enum Status: string
 * {
 *     use Enhancement;
 *
 *     case Active = 'active';
 *     case Inactive = 'inactive';
 * }
 * ```
 */
#[Attribute(Attribute::TARGET_CLASS)]
final class CollectedBy
{
    /**
     * @param  class-string<\Illuminate\Support\Collection>  $collectionClass  The collection class (must extend Collection).
     *
     * @throws InvalidArgumentException If the collection class does not extend Collection.
     */
    public function __construct(
        public readonly string $collectionClass,
    ) {
        if (!is_a($collectionClass, Collection::class, true)) {
            throw new InvalidArgumentException(
                sprintf(
                    'The collection class [%s] must extend %s.',
                    $collectionClass,
                    Collection::class,
                )
            );
        }
    }
}
