<?php

declare(strict_types=1);

use TimeZHero\EnhancedEnums\Tests\Fixtures\CamelCaseEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\EnumWithJsonTranslation;
use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerBackedEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerEnumWithZero;
use TimeZHero\EnhancedEnums\Tests\Fixtures\PureEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\SpecialCharacterEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\StringBackedEnum;

describe('getLabel() with the keys strategy', function () {
    it('translates from enums.{snake_case_enum}.{value}', function () {
        expect(StringBackedEnum::Active->getLabel())->toBe('Active');
    });

    it('translates integer backing values, zero included', function () {
        expect(IntegerBackedEnum::High->getLabel())->toBe('High Priority')
            ->and(IntegerEnumWithZero::None->getLabel())->toBe('None');
    });

    it('follows the current locale', function () {
        app()->setLocale('it');

        expect(StringBackedEnum::Pending->getLabel())->toBe('In attesa');
    });

    it('uses the fallback locale when the current one has no translation', function () {
        app()->setLocale('it');

        expect(IntegerBackedEnum::Low->getLabel())->toBe('Low Priority');
    });

    it('falls back to the headlined case name when no translation exists', function () {
        expect(CamelCaseEnum::FirstOption->getLabel())->toBe('First Option');
    });

    it('falls back to the headlined case name when the key names a translation group', function () {
        expect(SpecialCharacterEnum::WithDot->getLabel())->toBe('With Dot');
    });

    it('translates a pure enum by case name', function () {
        expect(PureEnum::Draft->getLabel())->toBe('Draft Document')
            ->and(PureEnum::InReview->getLabel())->toBe('In Review');
    });
});

describe('getLabel() with the json strategy', function () {
    it('translates the backing value itself', function () {
        expect(EnumWithJsonTranslation::Active->getLabel())->toBe('Active Status (Translated)');
    });

    it('follows the current locale', function () {
        app()->setLocale('it');

        expect(EnumWithJsonTranslation::Inactive->getLabel())->toBe('Stato Inattivo');
    });

    it('returns the backing value when no translation exists', function () {
        expect(EnumWithJsonTranslation::Untranslated->getLabel())->toBe('Untranslated Status');
    });

    it('returns the backing value when it names a translation group', function () {
        expect(EnumWithJsonTranslation::WholeGroup->getLabel())->toBe('enums');
    });
});
