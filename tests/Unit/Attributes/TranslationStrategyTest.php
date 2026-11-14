<?php

declare(strict_types=1);

use TimeZHero\EnhancedEnums\Enums\Attributes\TranslationStrategy;
use TimeZHero\EnhancedEnums\Enums\Translation;

describe('#[TranslationStrategy]', function () {
    it('defaults to the keys strategy', function () {
        expect(new TranslationStrategy()->strategy)->toBe(Translation::Keys);
    });

    it('holds the given strategy', function () {
        expect(new TranslationStrategy(Translation::Json)->strategy)->toBe(Translation::Json);
    });

    it('targets classes only', function () {
        $attribute = array_first(new ReflectionClass(TranslationStrategy::class)->getAttributes(Attribute::class))->newInstance();

        expect($attribute->flags)->toBe(Attribute::TARGET_CLASS);
    });
});
