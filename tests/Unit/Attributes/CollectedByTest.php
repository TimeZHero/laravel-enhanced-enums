<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use TimeZHero\EnhancedEnums\Enums\Attributes\CollectedBy;
use TimeZHero\EnhancedEnums\Tests\Fixtures\CustomEnumCollection;

describe('#[CollectedBy]', function () {
    it('accepts the base collection and its subclasses', function (string $collectionClass) {
        expect(new CollectedBy($collectionClass)->collectionClass)->toBe($collectionClass);
    })->with([Collection::class, CustomEnumCollection::class]);

    it('rejects a class that is not a collection', function (string $collectionClass) {
        new CollectedBy($collectionClass);
    })->with([stdClass::class, 'Missing\\CollectionClass'])
        ->throws(InvalidArgumentException::class, 'must extend Illuminate\Support\Collection');

    it('targets classes only', function () {
        $attribute = array_first(new ReflectionClass(CollectedBy::class)->getAttributes(Attribute::class))->newInstance();

        expect($attribute->flags)->toBe(Attribute::TARGET_CLASS);
    });
});
