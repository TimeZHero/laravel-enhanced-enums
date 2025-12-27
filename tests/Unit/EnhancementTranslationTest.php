<?php

use Illuminate\Support\Facades\App;
use TimeZHero\EnhancedEnums\Tests\Fixtures\CamelCaseEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\EnumWithJsonTranslation;
use TimeZHero\EnhancedEnums\Tests\Fixtures\EnumWithKeysTranslation;
use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerBackedEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\StringBackedEnum;

beforeEach(function () {
    App::setLocale('en');
});

// =============================================================================
// KEYS STRATEGY TESTS
// =============================================================================

describe('getLabel() with keys strategy', function () {
    it('returns translated value', function () {
        expect(StringBackedEnum::Active->getLabel())->toBe('Active');
    });

    it('translates all cases', function () {
        expect(StringBackedEnum::Active->getLabel())->toBe('Active');
        expect(StringBackedEnum::Inactive->getLabel())->toBe('Inactive');
        expect(StringBackedEnum::Pending->getLabel())->toBe('Pending');
        expect(StringBackedEnum::Archived->getLabel())->toBe('Archived');
    });

    it('uses explicit keys strategy attribute', function () {
        expect(EnumWithKeysTranslation::Active->getLabel())->toBe('Translated Active');
        expect(EnumWithKeysTranslation::Inactive->getLabel())->toBe('Translated Inactive');
    });

    it('respects locale changes', function () {
        App::setLocale('it');

        expect(StringBackedEnum::Active->getLabel())->toBe('Attivo');
        expect(StringBackedEnum::Inactive->getLabel())->toBe('Inattivo');
        expect(StringBackedEnum::Pending->getLabel())->toBe('In attesa');
        expect(StringBackedEnum::Archived->getLabel())->toBe('Archiviato');
    });

    it('with keys strategy respects locale', function () {
        App::setLocale('it');

        expect(EnumWithKeysTranslation::Active->getLabel())->toBe('Attivo Tradotto');
        expect(EnumWithKeysTranslation::Inactive->getLabel())->toBe('Inattivo Tradotto');
    });

    it('falls back to fallback locale when translation missing', function () {
        App::setLocale('fr');

        // Laravel falls back to the fallback locale (usually 'en')
        expect(StringBackedEnum::Active->getLabel())->toBe('Active');
    });

    it('converts CamelCase class name to snake_case for translation key', function () {
        // CamelCaseEnum should use enums.camel_case_enum.{value}
        $label = CamelCaseEnum::FirstOption->getLabel();

        // No translation exists, so it returns the key
        expect($label)->toBe('enums.camel_case_enum.first');
    });

    it('handles integer-backed enum translations', function () {
        // Integer values are used as translation keys
        expect(IntegerBackedEnum::Low->getLabel())->toBe('Low Priority');
        expect(IntegerBackedEnum::High->getLabel())->toBe('High Priority');
        expect(IntegerBackedEnum::Critical->getLabel())->toBe('Critical Priority');
    });
});

// =============================================================================
// JSON STRATEGY TESTS
// =============================================================================

describe('getLabel() with JSON strategy', function () {
    it('uses JSON strategy when attribute present', function () {
        expect(EnumWithJsonTranslation::Active->getLabel())->toBe('Active Status (Translated)');
    });

    it('translates all JSON strategy cases', function () {
        expect(EnumWithJsonTranslation::Active->getLabel())->toBe('Active Status (Translated)');
        expect(EnumWithJsonTranslation::Inactive->getLabel())->toBe('Inactive Status (Translated)');
    });

    it('with JSON strategy respects locale', function () {
        App::setLocale('it');

        expect(EnumWithJsonTranslation::Active->getLabel())->toBe('Stato Attivo');
        expect(EnumWithJsonTranslation::Inactive->getLabel())->toBe('Stato Inattivo');
    });

    it('with JSON falls back to value when translation missing', function () {
        App::setLocale('fr');

        // JSON translation falls back to the value itself
        expect(EnumWithJsonTranslation::Active->getLabel())->toBe('Active Status');
        expect(EnumWithJsonTranslation::Inactive->getLabel())->toBe('Inactive Status');
    });
});

// =============================================================================
// TRANSLATION STRATEGY RESOLUTION TESTS
// =============================================================================

describe('translation strategy resolution', function () {
    it('defaults to keys strategy when no attribute', function () {
        // StringBackedEnum has no TranslationStrategy attribute
        // It should use keys strategy by default
        $label = StringBackedEnum::Active->getLabel();

        // Keys strategy looks for enums.string_backed_enum.active
        expect($label)->toBe('Active');
    });

    it('respects explicit keys strategy attribute', function () {
        // EnumWithKeysTranslation has #[TranslationStrategy(TranslationStrategy::KEYS)]
        expect(EnumWithKeysTranslation::Active->getLabel())->toBe('Translated Active');
    });

    it('respects JSON strategy attribute', function () {
        // EnumWithJsonTranslation has #[TranslationStrategy(TranslationStrategy::JSON)]
        expect(EnumWithJsonTranslation::Active->getLabel())->toBe('Active Status (Translated)');
    });
});

// =============================================================================
// LOCALE EDGE CASES
// =============================================================================

describe('locale edge cases', function () {
    it('handles rapid locale switching', function () {
        App::setLocale('en');
        expect(StringBackedEnum::Active->getLabel())->toBe('Active');

        App::setLocale('it');
        expect(StringBackedEnum::Active->getLabel())->toBe('Attivo');

        App::setLocale('en');
        expect(StringBackedEnum::Active->getLabel())->toBe('Active');
    });

    it('getLabel is called fresh each time (no caching)', function () {
        App::setLocale('en');
        $label1 = StringBackedEnum::Active->getLabel();

        App::setLocale('it');
        $label2 = StringBackedEnum::Active->getLabel();

        expect($label1)->toBe('Active');
        expect($label2)->toBe('Attivo');
    });

    it('works with different locale for each enum instance', function () {
        App::setLocale('en');
        $activeEn = StringBackedEnum::Active->getLabel();

        App::setLocale('it');
        $inactiveIt = StringBackedEnum::Inactive->getLabel();

        expect($activeEn)->toBe('Active');
        expect($inactiveIt)->toBe('Inattivo');
    });
});

// =============================================================================
// TOSELECTIONLIST WITH TRANSLATIONS
// =============================================================================

describe('toSelectList() with translations', function () {
    it('contains translated labels', function () {
        $list = StringBackedEnum::toSelectList();

        expect($list->get('active'))->toBe('Active');
        expect($list->get('inactive'))->toBe('Inactive');
    });

    it('labels change with locale', function () {
        App::setLocale('en');
        $englishList = StringBackedEnum::toSelectList();

        App::setLocale('it');
        $italianList = StringBackedEnum::toSelectList();

        expect($englishList->get('active'))->toBe('Active');
        expect($italianList->get('active'))->toBe('Attivo');
    });

    it('all values in select list are translated strings', function () {
        $list = StringBackedEnum::toSelectList();

        foreach ($list as $label) {
            expect($label)->toBeString();
            expect(strlen($label))->toBeGreaterThan(0);
        }
    });
});
