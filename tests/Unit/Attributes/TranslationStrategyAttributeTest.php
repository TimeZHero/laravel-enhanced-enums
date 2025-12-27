<?php

use TimeZHero\EnhancedEnums\Enums\Attributes\TranslationStrategy;
use TimeZHero\EnhancedEnums\Tests\Fixtures\EnumWithJsonTranslation;
use TimeZHero\EnhancedEnums\Tests\Fixtures\EnumWithKeysTranslation;
use TimeZHero\EnhancedEnums\Tests\Fixtures\StringBackedEnum;

describe('TranslationStrategy attribute', function () {
    it('defines KEYS constant', function () {
        expect(TranslationStrategy::KEYS)->toBe('keys');
    });

    it('defines JSON constant', function () {
        expect(TranslationStrategy::JSON)->toBe('json');
    });

    it('defaults to keys', function () {
        $attribute = new TranslationStrategy;

        expect($attribute->strategy)->toBe(TranslationStrategy::KEYS);
    });

    it('can be set to JSON', function () {
        $attribute = new TranslationStrategy(TranslationStrategy::JSON);

        expect($attribute->strategy)->toBe(TranslationStrategy::JSON);
    });

    it('can be set to keys explicitly', function () {
        $attribute = new TranslationStrategy(TranslationStrategy::KEYS);

        expect($attribute->strategy)->toBe(TranslationStrategy::KEYS);
    });

    it('is found on JSON enum', function () {
        $reflection = new ReflectionEnum(EnumWithJsonTranslation::class);
        $attributes = $reflection->getAttributes(TranslationStrategy::class);

        expect($attributes)->toHaveCount(1);

        $instance = $attributes[0]->newInstance();

        expect($instance->strategy)->toBe(TranslationStrategy::JSON);
    });

    it('is found on keys enum', function () {
        $reflection = new ReflectionEnum(EnumWithKeysTranslation::class);
        $attributes = $reflection->getAttributes(TranslationStrategy::class);

        expect($attributes)->toHaveCount(1);

        $instance = $attributes[0]->newInstance();

        expect($instance->strategy)->toBe(TranslationStrategy::KEYS);
    });

    it('is not present on enum without attribute', function () {
        $reflection = new ReflectionEnum(StringBackedEnum::class);
        $attributes = $reflection->getAttributes(TranslationStrategy::class);

        expect($attributes)->toBeEmpty();
    });

    it('has readonly strategy property', function () {
        $reflection = new ReflectionClass(TranslationStrategy::class);
        $property = $reflection->getProperty('strategy');

        expect($property->isReadOnly())->toBeTrue();
    });

    it('is a final class', function () {
        $reflection = new ReflectionClass(TranslationStrategy::class);

        expect($reflection->isFinal())->toBeTrue();
    });

    it('targets class only', function () {
        $reflection = new ReflectionClass(TranslationStrategy::class);
        $attributes = $reflection->getAttributes(Attribute::class);

        expect($attributes)->toHaveCount(1);

        $attrInstance = $attributes[0]->newInstance();

        expect($attrInstance->flags)->toBe(Attribute::TARGET_CLASS);
    });

    it('accepts string value', function () {
        $attribute = new TranslationStrategy('json');

        expect($attribute->strategy)->toBe('json');
    });
});
