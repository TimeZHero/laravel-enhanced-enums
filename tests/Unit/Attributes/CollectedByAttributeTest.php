<?php

use Illuminate\Support\Collection;
use TimeZHero\EnhancedEnums\Enums\Attributes\CollectedBy;
use TimeZHero\EnhancedEnums\Tests\Fixtures\CustomEnumCollection;
use TimeZHero\EnhancedEnums\Tests\Fixtures\EnumWithCustomCollection;
use TimeZHero\EnhancedEnums\Tests\Fixtures\StringBackedEnum;

describe('CollectedBy attribute', function () {
    it('can be instantiated', function () {
        $attribute = new CollectedBy(CustomEnumCollection::class);

        expect($attribute->collectionClass)->toBe(CustomEnumCollection::class);
    });

    it('accepts Collection class directly', function () {
        $attribute = new CollectedBy(Collection::class);

        expect($attribute->collectionClass)->toBe(Collection::class);
    });

    it('throws exception for non-collection class', function () {
        expect(fn () => new CollectedBy(stdClass::class))
            ->toThrow(
                InvalidArgumentException::class,
                'The collection class [stdClass] must extend Illuminate\Support\Collection.'
            );
    });

    it('throws exception for non-existent class', function () {
        expect(fn () => new CollectedBy('NonExistentClass'))
            ->toThrow(InvalidArgumentException::class);
    });

    it('is found on enum', function () {
        $reflection = new ReflectionEnum(EnumWithCustomCollection::class);
        $attributes = $reflection->getAttributes(CollectedBy::class);

        expect($attributes)->toHaveCount(1);
    });

    it('can be resolved', function () {
        $reflection = new ReflectionEnum(EnumWithCustomCollection::class);
        $attributes = $reflection->getAttributes(CollectedBy::class);

        $instance = $attributes[0]->newInstance();

        expect($instance)
            ->toBeInstanceOf(CollectedBy::class)
            ->and($instance->collectionClass)->toBe(CustomEnumCollection::class);
    });

    it('is not present on enum without attribute', function () {
        $reflection = new ReflectionEnum(StringBackedEnum::class);
        $attributes = $reflection->getAttributes(CollectedBy::class);

        expect($attributes)->toBeEmpty();
    });

    it('has readonly collection class property', function () {
        $reflection = new ReflectionClass(CollectedBy::class);
        $property = $reflection->getProperty('collectionClass');

        expect($property->isReadOnly())->toBeTrue();
    });

    it('is a final class', function () {
        $reflection = new ReflectionClass(CollectedBy::class);

        expect($reflection->isFinal())->toBeTrue();
    });

    it('targets class only', function () {
        $reflection = new ReflectionClass(CollectedBy::class);
        $attributes = $reflection->getAttributes(Attribute::class);

        expect($attributes)->toHaveCount(1);

        $attrInstance = $attributes[0]->newInstance();

        expect($attrInstance->flags)->toBe(Attribute::TARGET_CLASS);
    });
});
