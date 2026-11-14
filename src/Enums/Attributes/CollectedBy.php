<?php

declare(strict_types=1);

namespace TimeZHero\EnhancedEnums\Enums\Attributes;

use Attribute;
use Illuminate\Support\Collection;
use InvalidArgumentException;

#[Attribute(Attribute::TARGET_CLASS)]
final readonly class CollectedBy
{
    /**
     * @param  class-string<Collection>  $collectionClass
     *
     * @throws InvalidArgumentException
     */
    public function __construct(
        public string $collectionClass,
    ) {
        if (!is_a($collectionClass, Collection::class, true)) {
            throw new InvalidArgumentException(
                "The collection class [{$collectionClass}] must extend ".Collection::class.'.'
            );
        }
    }
}
