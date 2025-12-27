<?php

/**
 * Comprehensive tests to ensure 100% code coverage.
 *
 * This file tests all remaining edge cases and code branches
 * that might not be covered by the more focused test files.
 */

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use TimeZHero\EnhancedEnums\Tests\Fixtures\CustomEnumCollection;
use TimeZHero\EnhancedEnums\Tests\Fixtures\EnumWithCustomCollection;
use TimeZHero\EnhancedEnums\Tests\Fixtures\EnumWithJsonTranslation;
use TimeZHero\EnhancedEnums\Tests\Fixtures\EnumWithKeysTranslation;
use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerBackedEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerEnumWithZero;
use TimeZHero\EnhancedEnums\Tests\Fixtures\SingleCaseEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\SpecialCharacterEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\StringBackedEnum;

beforeEach(function () {
    App::setLocale('en');
});

// =============================================================================
// ALL METHODS ON ALL ENUM TYPES
// =============================================================================

describe('all methods work on string-backed enums', function () {
    it('values() returns all string values', function () {
        $values = StringBackedEnum::values();
        expect($values)->toBe(['active', 'inactive', 'pending', 'archived']);
    });

    it('names() returns all case names', function () {
        $names = StringBackedEnum::names();
        expect($names)->toBe(['Active', 'Inactive', 'Pending', 'Archived']);
    });

    it('collect() returns Collection with all cases', function () {
        $collection = StringBackedEnum::collect();
        expect($collection)->toBeInstanceOf(Collection::class)->toHaveCount(4);
    });

    it('toSelectList() returns keyed collection', function () {
        $list = StringBackedEnum::toSelectList();
        expect($list)->toBeInstanceOf(Collection::class)->toHaveCount(4);
    });

    it('getLabel() returns translated string', function () {
        expect(StringBackedEnum::Active->getLabel())->toBeString();
    });

    it('is() compares correctly', function () {
        expect(StringBackedEnum::Active->is(StringBackedEnum::Active))->toBeTrue();
        expect(StringBackedEnum::Active->is('active'))->toBeTrue();
        expect(StringBackedEnum::Active->is(null))->toBeFalse();
    });

    it('isNot() compares correctly', function () {
        expect(StringBackedEnum::Active->isNot(StringBackedEnum::Inactive))->toBeTrue();
        expect(StringBackedEnum::Active->isNot('active'))->toBeFalse();
    });

    it('isIn() finds value in iterable', function () {
        expect(StringBackedEnum::Active->isIn(['active']))->toBeTrue();
        expect(StringBackedEnum::Active->isIn([]))->toBeFalse();
    });

    it('isNotIn() checks absence in iterable', function () {
        expect(StringBackedEnum::Active->isNotIn(['inactive']))->toBeTrue();
        expect(StringBackedEnum::Active->isNotIn(['active']))->toBeFalse();
    });

    it('wrap() wraps values correctly', function () {
        expect(StringBackedEnum::wrap('active'))->toBe(StringBackedEnum::Active);
        expect(StringBackedEnum::wrap(StringBackedEnum::Active))->toBe(StringBackedEnum::Active);
        expect(StringBackedEnum::wrap(null))->toBeNull();
        expect(StringBackedEnum::wrap('invalid'))->toBeNull();
    });
});

describe('all methods work on integer-backed enums', function () {
    it('values() returns all integer values', function () {
        $values = IntegerBackedEnum::values();
        expect($values)->toBe([1, 2, 3, 4]);
    });

    it('names() returns all case names', function () {
        $names = IntegerBackedEnum::names();
        expect($names)->toBe(['Low', 'Medium', 'High', 'Critical']);
    });

    it('collect() returns Collection with all cases', function () {
        $collection = IntegerBackedEnum::collect();
        expect($collection)->toBeInstanceOf(Collection::class)->toHaveCount(4);
    });

    it('toSelectList() returns keyed collection', function () {
        $list = IntegerBackedEnum::toSelectList();
        expect($list)->toBeInstanceOf(Collection::class)->toHaveCount(4);
    });

    it('getLabel() returns translated string', function () {
        expect(IntegerBackedEnum::Low->getLabel())->toBeString();
    });

    it('is() compares correctly', function () {
        expect(IntegerBackedEnum::Low->is(IntegerBackedEnum::Low))->toBeTrue();
        expect(IntegerBackedEnum::Low->is(1))->toBeTrue();
        expect(IntegerBackedEnum::Low->is(null))->toBeFalse();
    });

    it('isNot() compares correctly', function () {
        expect(IntegerBackedEnum::Low->isNot(IntegerBackedEnum::High))->toBeTrue();
        expect(IntegerBackedEnum::Low->isNot(1))->toBeFalse();
    });

    it('isIn() finds value in iterable', function () {
        expect(IntegerBackedEnum::Low->isIn([1, 2]))->toBeTrue();
        expect(IntegerBackedEnum::Low->isIn([]))->toBeFalse();
    });

    it('isNotIn() checks absence in iterable', function () {
        expect(IntegerBackedEnum::Low->isNotIn([2, 3]))->toBeTrue();
        expect(IntegerBackedEnum::Low->isNotIn([1]))->toBeFalse();
    });

    it('wrap() wraps values correctly', function () {
        expect(IntegerBackedEnum::wrap(1))->toBe(IntegerBackedEnum::Low);
        expect(IntegerBackedEnum::wrap(IntegerBackedEnum::Low))->toBe(IntegerBackedEnum::Low);
        expect(IntegerBackedEnum::wrap(null))->toBeNull();
        expect(IntegerBackedEnum::wrap(999))->toBeNull();
    });
});

// =============================================================================
// CUSTOM COLLECTION COMPLETE WORKFLOW
// =============================================================================

describe('custom collection complete workflow', function () {
    it('collect() returns CustomEnumCollection instance', function () {
        $collection = EnumWithCustomCollection::collect();
        expect($collection)->toBeInstanceOf(CustomEnumCollection::class);
    });

    it('custom methods are available on collection', function () {
        $collection = EnumWithCustomCollection::collect();

        expect($collection->isCustomCollection())->toBeTrue();
        expect($collection->active())->toHaveCount(1);
    });

    it('standard Collection methods still work', function () {
        $collection = EnumWithCustomCollection::collect();

        expect($collection->count())->toBe(3);
        expect($collection->first())->toBe(EnumWithCustomCollection::Active);
        expect($collection->pluck('value')->all())->toBe(['active', 'inactive', 'pending']);
    });

    it('toSelectList still works with custom collection enum', function () {
        $list = EnumWithCustomCollection::toSelectList();

        expect($list)->toBeInstanceOf(Collection::class);
        expect($list)->toHaveCount(3);
    });
});

// =============================================================================
// TRANSLATION STRATEGY COMPLETE WORKFLOW
// =============================================================================

describe('translation strategy complete workflow', function () {
    it('enum without attribute uses keys strategy', function () {
        $label = StringBackedEnum::Active->getLabel();
        // Keys strategy: enums.string_backed_enum.active -> "Active"
        expect($label)->toBe('Active');
    });

    it('enum with explicit keys strategy uses keys', function () {
        $label = EnumWithKeysTranslation::Active->getLabel();
        // Keys strategy: enums.enum_with_keys_translation.active -> "Translated Active"
        expect($label)->toBe('Translated Active');
    });

    it('enum with JSON strategy uses direct translation', function () {
        $label = EnumWithJsonTranslation::Active->getLabel();
        // JSON strategy: __('Active Status') -> "Active Status (Translated)"
        expect($label)->toBe('Active Status (Translated)');
    });

    it('all cases get translated', function () {
        // Test every case of each enum type
        expect(StringBackedEnum::Active->getLabel())->toBe('Active');
        expect(StringBackedEnum::Inactive->getLabel())->toBe('Inactive');
        expect(StringBackedEnum::Pending->getLabel())->toBe('Pending');
        expect(StringBackedEnum::Archived->getLabel())->toBe('Archived');

        expect(IntegerBackedEnum::Low->getLabel())->toBe('Low Priority');
        expect(IntegerBackedEnum::Medium->getLabel())->toBe('Medium Priority');
        expect(IntegerBackedEnum::High->getLabel())->toBe('High Priority');
        expect(IntegerBackedEnum::Critical->getLabel())->toBe('Critical Priority');
    });
});

// =============================================================================
// ALL CODE BRANCHES FOR is() METHOD
// =============================================================================

describe('is() method all branches', function () {
    it('returns false for null (first branch)', function () {
        expect(StringBackedEnum::Active->is(null))->toBeFalse();
        expect(IntegerBackedEnum::Low->is(null))->toBeFalse();
    });

    it('compares enum instances (second branch)', function () {
        expect(StringBackedEnum::Active->is(StringBackedEnum::Active))->toBeTrue();
        expect(StringBackedEnum::Active->is(StringBackedEnum::Inactive))->toBeFalse();
        expect(IntegerBackedEnum::Low->is(IntegerBackedEnum::Low))->toBeTrue();
        expect(IntegerBackedEnum::Low->is(IntegerBackedEnum::High))->toBeFalse();
    });

    it('compares raw values (third branch)', function () {
        expect(StringBackedEnum::Active->is('active'))->toBeTrue();
        expect(StringBackedEnum::Active->is('inactive'))->toBeFalse();
        expect(IntegerBackedEnum::Low->is(1))->toBeTrue();
        expect(IntegerBackedEnum::Low->is(2))->toBeFalse();
    });
});

// =============================================================================
// ALL CODE BRANCHES FOR wrap() METHOD
// =============================================================================

describe('wrap() method all branches', function () {
    it('returns null for null input (first branch)', function () {
        expect(StringBackedEnum::wrap(null))->toBeNull();
        expect(IntegerBackedEnum::wrap(null))->toBeNull();
    });

    it('returns same instance for enum input (second branch)', function () {
        $enum = StringBackedEnum::Active;
        expect(StringBackedEnum::wrap($enum))->toBe($enum);

        $intEnum = IntegerBackedEnum::Low;
        expect(IntegerBackedEnum::wrap($intEnum))->toBe($intEnum);
    });

    it('calls tryFrom for raw values (third branch)', function () {
        expect(StringBackedEnum::wrap('active'))->toBe(StringBackedEnum::Active);
        expect(StringBackedEnum::wrap('invalid'))->toBeNull();
        expect(IntegerBackedEnum::wrap(1))->toBe(IntegerBackedEnum::Low);
        expect(IntegerBackedEnum::wrap(999))->toBeNull();
    });
});

// =============================================================================
// ALL CODE BRANCHES FOR collect() METHOD
// =============================================================================

describe('collect() method all branches', function () {
    it('uses custom collection when attribute present (first branch)', function () {
        $collection = EnumWithCustomCollection::collect();
        expect($collection)->toBeInstanceOf(CustomEnumCollection::class);
    });

    it('uses default Collection when no attribute (second branch)', function () {
        $collection = StringBackedEnum::collect();
        expect($collection)->toBeInstanceOf(Collection::class);
        expect($collection)->not->toBeInstanceOf(CustomEnumCollection::class);
    });
});

// =============================================================================
// ALL CODE BRANCHES FOR isIn() METHOD
// =============================================================================

describe('isIn() method all branches', function () {
    it('returns true on first match (early return)', function () {
        expect(StringBackedEnum::Active->isIn(['active', 'inactive', 'pending']))->toBeTrue();
    });

    it('returns false when no match found', function () {
        expect(StringBackedEnum::Active->isIn(['inactive', 'pending', 'archived']))->toBeFalse();
    });

    it('returns false for empty iterable', function () {
        expect(StringBackedEnum::Active->isIn([]))->toBeFalse();
    });
});

// =============================================================================
// toSelectList() COMPLETE BEHAVIOR
// =============================================================================

describe('toSelectList() complete behavior', function () {
    it('chains collect -> sortBy -> keyBy -> map correctly', function () {
        $list = StringBackedEnum::toSelectList();

        // Check it's a Collection
        expect($list)->toBeInstanceOf(Collection::class);

        // Check it's keyed by value
        expect(array_keys($list->all()))->toContain('active', 'inactive', 'pending', 'archived');

        // Check values are labels
        foreach ($list as $value => $label) {
            expect($label)->toBeString();
            expect(strlen($label))->toBeGreaterThan(0);
        }

        // Check sorting (alphabetically by value/key)
        $keys = $list->keys()->all();
        expect($keys)->toBe(['active', 'archived', 'inactive', 'pending']);
    });
});

// =============================================================================
// EDGE CASES FOR resolveTranslationStrategy()
// =============================================================================

describe('resolveTranslationStrategy() branches', function () {
    it('returns KEYS when no attribute (empty attributes)', function () {
        // StringBackedEnum has no TranslationStrategy attribute
        $label = StringBackedEnum::Active->getLabel();
        // Should use keys strategy
        expect($label)->toBe('Active');
    });

    it('returns strategy from attribute when present', function () {
        // EnumWithJsonTranslation has TranslationStrategy::JSON
        $label = EnumWithJsonTranslation::Active->getLabel();
        // Should use JSON strategy
        expect($label)->toBe('Active Status (Translated)');
    });
});

// =============================================================================
// EDGE CASES FOR resolveCollectionClass()
// =============================================================================

describe('resolveCollectionClass() branches', function () {
    it('returns null when no attribute (empty attributes)', function () {
        // StringBackedEnum has no CollectedBy attribute
        $collection = StringBackedEnum::collect();
        expect($collection)->toBeInstanceOf(Collection::class);
        expect($collection)->not->toBeInstanceOf(CustomEnumCollection::class);
    });

    it('returns collection class from attribute when present', function () {
        // EnumWithCustomCollection has CollectedBy attribute
        $collection = EnumWithCustomCollection::collect();
        expect($collection)->toBeInstanceOf(CustomEnumCollection::class);
    });
});

// =============================================================================
// COMPREHENSIVE COMPARISON TESTS
// =============================================================================

describe('comprehensive comparison scenarios', function () {
    it('all comparison methods work together', function () {
        $active = StringBackedEnum::Active;
        $inactive = StringBackedEnum::Inactive;

        // is + isNot are opposites
        expect($active->is(StringBackedEnum::Active))->toBeTrue();
        expect($active->isNot(StringBackedEnum::Active))->toBeFalse();

        expect($active->is(StringBackedEnum::Inactive))->toBeFalse();
        expect($active->isNot(StringBackedEnum::Inactive))->toBeTrue();

        // isIn + isNotIn are opposites
        $activeArray = [StringBackedEnum::Active];
        expect($active->isIn($activeArray))->toBeTrue();
        expect($active->isNotIn($activeArray))->toBeFalse();

        $inactiveArray = [StringBackedEnum::Inactive];
        expect($active->isIn($inactiveArray))->toBeFalse();
        expect($active->isNotIn($inactiveArray))->toBeTrue();
    });

    it('comparisons work with all value types', function () {
        $enum = StringBackedEnum::Active;

        // Enum instance
        expect($enum->is(StringBackedEnum::Active))->toBeTrue();

        // String value
        expect($enum->is('active'))->toBeTrue();

        // Null
        expect($enum->is(null))->toBeFalse();

        // Wrong type (integer for string enum)
        expect($enum->is(1))->toBeFalse();
    });
});

// =============================================================================
// SPECIAL CHARACTER HANDLING
// =============================================================================

describe('special character handling', function () {
    it('handles all special character values', function () {
        expect(SpecialCharacterEnum::wrap('has space'))->toBe(SpecialCharacterEnum::WithSpace);
        expect(SpecialCharacterEnum::wrap('has-dash'))->toBe(SpecialCharacterEnum::WithDash);
        expect(SpecialCharacterEnum::wrap('has_underscore'))->toBe(SpecialCharacterEnum::WithUnderscore);
        expect(SpecialCharacterEnum::wrap('has.dot'))->toBe(SpecialCharacterEnum::WithDot);
        expect(SpecialCharacterEnum::wrap('value123'))->toBe(SpecialCharacterEnum::WithNumber);
        expect(SpecialCharacterEnum::wrap('123'))->toBe(SpecialCharacterEnum::NumericString);
    });

    it('is() works with special characters', function () {
        expect(SpecialCharacterEnum::WithSpace->is('has space'))->toBeTrue();
        expect(SpecialCharacterEnum::WithDash->is('has-dash'))->toBeTrue();
        expect(SpecialCharacterEnum::NumericString->is('123'))->toBeTrue();
    });
});

// =============================================================================
// ZERO VALUE HANDLING
// =============================================================================

describe('zero value handling', function () {
    it('handles zero as valid enum value', function () {
        expect(IntegerEnumWithZero::wrap(0))->toBe(IntegerEnumWithZero::None);
        expect(IntegerEnumWithZero::None->is(0))->toBeTrue();
        expect(IntegerEnumWithZero::None->is('0'))->toBeTrue(); // Loose comparison
        expect(IntegerEnumWithZero::values())->toContain(0);
    });

    it('zero is different from null', function () {
        expect(IntegerEnumWithZero::None->is(null))->toBeFalse();
        expect(IntegerEnumWithZero::wrap(null))->toBeNull();
    });
});

// =============================================================================
// SINGLE CASE ENUM
// =============================================================================

describe('single case enum complete coverage', function () {
    it('all methods work on single-case enum', function () {
        expect(SingleCaseEnum::values())->toBe(['only']);
        expect(SingleCaseEnum::names())->toBe(['Only']);
        expect(SingleCaseEnum::collect())->toHaveCount(1);
        expect(SingleCaseEnum::toSelectList())->toHaveCount(1);
        expect(SingleCaseEnum::Only->getLabel())->toBe('The Only One');
        expect(SingleCaseEnum::Only->is(SingleCaseEnum::Only))->toBeTrue();
        expect(SingleCaseEnum::Only->is('only'))->toBeTrue();
        expect(SingleCaseEnum::Only->isNot('other'))->toBeTrue();
        expect(SingleCaseEnum::Only->isIn(['only']))->toBeTrue();
        expect(SingleCaseEnum::Only->isNotIn(['other']))->toBeTrue();
        expect(SingleCaseEnum::wrap('only'))->toBe(SingleCaseEnum::Only);
        expect(SingleCaseEnum::wrap('other'))->toBeNull();
    });
});
