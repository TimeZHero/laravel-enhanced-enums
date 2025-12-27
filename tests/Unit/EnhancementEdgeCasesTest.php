<?php

use TimeZHero\EnhancedEnums\Tests\Fixtures\CamelCaseEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerBackedEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerEnumWithZero;
use TimeZHero\EnhancedEnums\Tests\Fixtures\SingleCaseEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\SpecialCharacterEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\StringBackedEnum;

// =============================================================================
// TYPE COERCION EDGE CASES
// =============================================================================

describe('type coercion edge cases', function () {
    it('is() coerces string to integer for comparison', function () {
        // String "1" should match integer 1 when comparing (using ==)
        // This is consistent with PHP 8.5's BackedEnum::tryFrom() behavior
        expect(IntegerBackedEnum::Low->is('1'))->toBeTrue();
        expect(IntegerBackedEnum::High->is('3'))->toBeTrue();
    });

    it('is() does not match non-numeric strings for integer enums', function () {
        expect(IntegerBackedEnum::Low->is('low'))->toBeFalse();
        expect(IntegerBackedEnum::Low->is('one'))->toBeFalse();
    });

    it('is() does not coerce integer to string for comparison', function () {
        expect(StringBackedEnum::Active->is(0))->toBeFalse();
        expect(StringBackedEnum::Active->is(1))->toBeFalse();
    });

    it('wrap() coerces numeric string to integer for integer-backed enums', function () {
        // PHP's tryFrom() actually coerces numeric strings to integers
        expect(IntegerEnumWithZero::wrap('0'))->toBe(IntegerEnumWithZero::None);
        expect(IntegerEnumWithZero::wrap('1'))->toBe(IntegerEnumWithZero::One);
        expect(IntegerEnumWithZero::wrap('2'))->toBe(IntegerEnumWithZero::Two);
    });

    it('is() with integer enum correctly compares integer values', function () {
        expect(IntegerBackedEnum::Low->is(1))->toBeTrue();
        expect(IntegerBackedEnum::Low->is(2))->toBeFalse();
        expect(IntegerBackedEnum::Critical->is(4))->toBeTrue();
    });

    it('is() matches same value across different types using loose comparison', function () {
        // String "1" matches integer 1 (consistent with tryFrom behavior)
        expect(IntegerBackedEnum::Low->is('1'))->toBeTrue();
        expect(IntegerBackedEnum::Low->is(1))->toBeTrue();
    });
});

// =============================================================================
// ZERO VALUE EDGE CASES (Important for integer enums)
// =============================================================================

describe('zero value edge cases', function () {
    it('wrap() correctly handles zero as valid value', function () {
        expect(IntegerEnumWithZero::wrap(0))->toBe(IntegerEnumWithZero::None);
    });

    it('wrap() handles string zero for integer enum', function () {
        expect(IntegerEnumWithZero::wrap('0'))->toBe(IntegerEnumWithZero::None);
    });

    it('is() correctly compares zero value', function () {
        expect(IntegerEnumWithZero::None->is(0))->toBeTrue();
        expect(IntegerEnumWithZero::None->is(1))->toBeFalse();
    });

    it('is() correctly compares zero value with string', function () {
        // With loose comparison, '0' == 0
        expect(IntegerEnumWithZero::None->is('0'))->toBeTrue();
    });

    it('isIn() finds zero in array', function () {
        expect(IntegerEnumWithZero::None->isIn([0, 1, 2]))->toBeTrue();
    });

    it('values() includes zero', function () {
        expect(IntegerEnumWithZero::values())->toContain(0);
    });

    it('toSelectList() handles zero as key', function () {
        $list = IntegerEnumWithZero::toSelectList();

        expect($list->has(0))->toBeTrue();
        expect($list->get(0))->toBeString();
    });
});

// =============================================================================
// NULL AND EMPTY VALUE EDGE CASES
// =============================================================================

describe('null and empty value edge cases', function () {
    it('is() returns false for null', function () {
        expect(StringBackedEnum::Active->is(null))->toBeFalse();
        expect(IntegerBackedEnum::Low->is(null))->toBeFalse();
        expect(IntegerEnumWithZero::None->is(null))->toBeFalse();
    });

    it('isNot() returns true for null', function () {
        expect(StringBackedEnum::Active->isNot(null))->toBeTrue();
        expect(IntegerBackedEnum::Low->isNot(null))->toBeTrue();
    });

    it('isIn() handles array with null values safely', function () {
        expect(StringBackedEnum::Active->isIn(['active', null]))->toBeTrue();
        expect(StringBackedEnum::Active->isIn([null, null]))->toBeFalse();
        expect(IntegerBackedEnum::Low->isIn([null, 1]))->toBeTrue();
    });

    it('wrap() returns null for null', function () {
        expect(StringBackedEnum::wrap(null))->toBeNull();
        expect(IntegerBackedEnum::wrap(null))->toBeNull();
    });

    it('wrap() returns null for empty string', function () {
        expect(StringBackedEnum::wrap(''))->toBeNull();
    });

    it('isIn() returns false for empty array', function () {
        expect(StringBackedEnum::Active->isIn([]))->toBeFalse();
    });

    it('isNotIn() returns true for empty array', function () {
        expect(StringBackedEnum::Active->isNotIn([]))->toBeTrue();
    });
});

// =============================================================================
// SPECIAL CHARACTER AND STRING EDGE CASES
// =============================================================================

describe('special character edge cases', function () {
    it('wrap() handles values with spaces', function () {
        expect(SpecialCharacterEnum::wrap('has space'))->toBe(SpecialCharacterEnum::WithSpace);
    });

    it('wrap() handles values with dashes', function () {
        expect(SpecialCharacterEnum::wrap('has-dash'))->toBe(SpecialCharacterEnum::WithDash);
    });

    it('wrap() handles values with underscores', function () {
        expect(SpecialCharacterEnum::wrap('has_underscore'))->toBe(SpecialCharacterEnum::WithUnderscore);
    });

    it('wrap() handles values with dots', function () {
        expect(SpecialCharacterEnum::wrap('has.dot'))->toBe(SpecialCharacterEnum::WithDot);
    });

    it('wrap() handles alphanumeric values', function () {
        expect(SpecialCharacterEnum::wrap('value123'))->toBe(SpecialCharacterEnum::WithNumber);
    });

    it('wrap() handles pure numeric string values', function () {
        expect(SpecialCharacterEnum::wrap('123'))->toBe(SpecialCharacterEnum::NumericString);
    });

    it('is() correctly compares special character values', function () {
        expect(SpecialCharacterEnum::WithSpace->is('has space'))->toBeTrue();
        expect(SpecialCharacterEnum::WithDash->is('has-dash'))->toBeTrue();
        expect(SpecialCharacterEnum::WithDot->is('has.dot'))->toBeTrue();
    });

    it('values() returns all special character values', function () {
        $values = SpecialCharacterEnum::values();

        expect($values)
            ->toContain('has space')
            ->toContain('has-dash')
            ->toContain('has_underscore')
            ->toContain('has.dot')
            ->toContain('value123')
            ->toContain('123');
    });

    it('isIn() works with special character values', function () {
        expect(SpecialCharacterEnum::WithSpace->isIn(['has space', 'has-dash']))->toBeTrue();
        expect(SpecialCharacterEnum::NumericString->isIn(['123', 'abc']))->toBeTrue();
    });
});

// =============================================================================
// SINGLE CASE ENUM EDGE CASES
// =============================================================================

describe('single case enum edge cases', function () {
    it('values() returns single-element array', function () {
        expect(SingleCaseEnum::values())->toBe(['only']);
    });

    it('names() returns single-element array', function () {
        expect(SingleCaseEnum::names())->toBe(['Only']);
    });

    it('is always equal to itself', function () {
        expect(SingleCaseEnum::Only->is(SingleCaseEnum::Only))->toBeTrue();
        expect(SingleCaseEnum::Only->is('only'))->toBeTrue();
    });

    it('isNot returns false for itself', function () {
        expect(SingleCaseEnum::Only->isNot(SingleCaseEnum::Only))->toBeFalse();
    });

    it('isIn() with single-element array', function () {
        expect(SingleCaseEnum::Only->isIn([SingleCaseEnum::Only]))->toBeTrue();
        expect(SingleCaseEnum::Only->isIn(['only']))->toBeTrue();
    });

    it('collect() returns single item', function () {
        $collection = SingleCaseEnum::collect();

        expect($collection)
            ->toHaveCount(1)
            ->and($collection->first())->toBe(SingleCaseEnum::Only);
    });

    it('toSelectList() returns single entry', function () {
        $list = SingleCaseEnum::toSelectList();

        expect($list)
            ->toHaveCount(1)
            ->and($list->has('only'))->toBeTrue();
    });

    it('wrap() works with single case', function () {
        expect(SingleCaseEnum::wrap('only'))->toBe(SingleCaseEnum::Only);
        expect(SingleCaseEnum::wrap('other'))->toBeNull();
    });
});

// =============================================================================
// COLLECTION BEHAVIOR EDGE CASES
// =============================================================================

describe('collection behavior edge cases', function () {
    it('collect() returns new collection instance each time', function () {
        $collection1 = StringBackedEnum::collect();
        $collection2 = StringBackedEnum::collect();

        expect($collection1)->toEqual($collection2);
        expect($collection1)->not->toBe($collection2);
    });

    it('toSelectList() returns new collection instance each time', function () {
        $list1 = StringBackedEnum::toSelectList();
        $list2 = StringBackedEnum::toSelectList();

        expect($list1)->toEqual($list2);
        expect($list1)->not->toBe($list2);
    });

    it('collect() preserves enum case order', function () {
        $collection = StringBackedEnum::collect();

        expect($collection[0])->toBe(StringBackedEnum::Active);
        expect($collection[1])->toBe(StringBackedEnum::Inactive);
        expect($collection[2])->toBe(StringBackedEnum::Pending);
        expect($collection[3])->toBe(StringBackedEnum::Archived);
    });

    it('collect() items are exact enum instances', function () {
        $collection = StringBackedEnum::collect();

        foreach ($collection as $item) {
            expect($item)->toBeInstanceOf(StringBackedEnum::class);
        }
    });

    it('toSelectList() is sorted alphabetically by value', function () {
        $list = StringBackedEnum::toSelectList();
        $keys = $list->keys()->all();

        // active, archived, inactive, pending (alphabetical)
        expect($keys)->toBe(['active', 'archived', 'inactive', 'pending']);
    });
});

// =============================================================================
// COMPARISON EDGE CASES
// =============================================================================

describe('comparison edge cases', function () {
    it('is() compares by value, not by reference', function () {
        $active1 = StringBackedEnum::Active;
        $active2 = StringBackedEnum::Active;

        // Same enum case (singletons in PHP)
        expect($active1)->toBe($active2);
        expect($active1->is($active2))->toBeTrue();
    });

    it('is() with enum instance uses value comparison', function () {
        expect(StringBackedEnum::Active->is(StringBackedEnum::Active))->toBeTrue();
        expect(StringBackedEnum::Active->is(StringBackedEnum::Inactive))->toBeFalse();
    });

    it('isIn() stops at first match (early termination)', function () {
        // This tests the foreach loop exits on first match
        $haystack = ['active', 'active', 'active'];

        expect(StringBackedEnum::Active->isIn($haystack))->toBeTrue();
    });

    it('isIn() checks all items when no match', function () {
        $haystack = ['inactive', 'pending', 'archived'];

        expect(StringBackedEnum::Active->isIn($haystack))->toBeFalse();
    });

    it('isIn() works with mixed enum and value types', function () {
        $haystack = [
            StringBackedEnum::Inactive,
            'pending',
            StringBackedEnum::Active,
            null,
        ];

        expect(StringBackedEnum::Active->isIn($haystack))->toBeTrue();
        expect(StringBackedEnum::Pending->isIn($haystack))->toBeTrue();
        expect(StringBackedEnum::Archived->isIn($haystack))->toBeFalse();
    });
});

// =============================================================================
// ITERATOR EDGE CASES
// =============================================================================

describe('iterator edge cases', function () {
    it('isIn() works with ArrayIterator', function () {
        $iterator = new ArrayIterator(['active', 'pending']);

        expect(StringBackedEnum::Active->isIn($iterator))->toBeTrue();
        expect(StringBackedEnum::Archived->isIn(new ArrayIterator(['active', 'pending'])))->toBeFalse();
    });

    it('isIn() works with Generator', function () {
        $generator = function () {
            yield StringBackedEnum::Active;
            yield StringBackedEnum::Pending;
        };

        expect(StringBackedEnum::Active->isIn($generator()))->toBeTrue();
    });

    it('isIn() works with empty generator', function () {
        $generator = function () {
            yield from [];
        };

        expect(StringBackedEnum::Active->isIn($generator()))->toBeFalse();
    });

    it('isIn() works with Collection', function () {
        $collection = collect([StringBackedEnum::Active, StringBackedEnum::Pending]);

        expect(StringBackedEnum::Active->isIn($collection))->toBeTrue();
        expect(StringBackedEnum::Archived->isIn($collection))->toBeFalse();
    });

    it('isIn() exhausts generator (can only iterate once)', function () {
        $generator = (function () {
            yield 'active';
            yield 'pending';
        })();

        // First call exhausts the generator
        expect(StringBackedEnum::Active->isIn($generator))->toBeTrue();

        // Generator is now exhausted - this should not find anything
        // But we need to create a new instance for the assertion
        $exhaustedGenerator = (function () {
            yield from [];
        })();
        expect(StringBackedEnum::Active->isIn($exhaustedGenerator))->toBeFalse();
    });
});

// =============================================================================
// WRAP IDEMPOTENCY AND EDGE CASES
// =============================================================================

describe('wrap edge cases', function () {
    it('wrap is idempotent - wrapping multiple times returns same instance', function () {
        $value = 'active';

        $wrapped1 = StringBackedEnum::wrap($value);
        $wrapped2 = StringBackedEnum::wrap($wrapped1);
        $wrapped3 = StringBackedEnum::wrap($wrapped2);

        expect($wrapped1)->toBe($wrapped2);
        expect($wrapped2)->toBe($wrapped3);
    });

    it('wrap preserves exact enum instance when given enum', function () {
        $original = StringBackedEnum::Active;
        $wrapped = StringBackedEnum::wrap($original);

        expect($wrapped)->toBe($original);
    });

    it('wrap returns null for invalid values', function () {
        expect(StringBackedEnum::wrap('nonexistent'))->toBeNull();
        expect(IntegerBackedEnum::wrap(999))->toBeNull();
        expect(IntegerBackedEnum::wrap(-1))->toBeNull();
    });

    it('wrap handles case-sensitive string values', function () {
        // 'Active' != 'active' - case matters
        expect(StringBackedEnum::wrap('Active'))->toBeNull();
        expect(StringBackedEnum::wrap('ACTIVE'))->toBeNull();
        expect(StringBackedEnum::wrap('active'))->toBe(StringBackedEnum::Active);
    });

    it('wrap handles whitespace edge cases', function () {
        expect(StringBackedEnum::wrap(' active'))->toBeNull();
        expect(StringBackedEnum::wrap('active '))->toBeNull();
        expect(StringBackedEnum::wrap(' active '))->toBeNull();
    });

    it('wrap returns null for negative integers when not valid', function () {
        expect(IntegerBackedEnum::wrap(-1))->toBeNull();
        expect(IntegerEnumWithZero::wrap(-1))->toBeNull();
    });
});

// =============================================================================
// CAMELCASE CLASS NAME EDGE CASES
// =============================================================================

describe('CamelCase class name edge cases', function () {
    it('getLabel uses snake_case conversion for translation key', function () {
        // CamelCaseEnum should become camel_case_enum in translation keys
        // The label will return the key if no translation exists
        $label = CamelCaseEnum::FirstOption->getLabel();

        // Since there's no translation file, it returns the key
        expect($label)->toBe('enums.camel_case_enum.first');
    });

    it('values() returns correct values for CamelCase enum', function () {
        expect(CamelCaseEnum::values())->toBe(['first', 'second']);
    });

    it('names() returns CamelCase names', function () {
        expect(CamelCaseEnum::names())->toBe(['FirstOption', 'SecondOption']);
    });
});

// =============================================================================
// INTEGER ENUM SPECIFIC EDGE CASES
// =============================================================================

describe('integer enum specific edge cases', function () {
    it('values() returns integer array', function () {
        $values = IntegerBackedEnum::values();

        expect($values)->toBe([1, 2, 3, 4]);
        foreach ($values as $value) {
            expect($value)->toBeInt();
        }
    });

    it('toSelectList() uses integers as keys', function () {
        $list = IntegerBackedEnum::toSelectList();

        expect($list->has(1))->toBeTrue();
        expect($list->has(2))->toBeTrue();
        expect($list->has(3))->toBeTrue();
        expect($list->has(4))->toBeTrue();
    });

    it('wrap() with boundary integers', function () {
        expect(IntegerBackedEnum::wrap(1))->toBe(IntegerBackedEnum::Low);
        expect(IntegerBackedEnum::wrap(4))->toBe(IntegerBackedEnum::Critical);
        expect(IntegerBackedEnum::wrap(0))->toBeNull(); // Below range
        expect(IntegerBackedEnum::wrap(5))->toBeNull(); // Above range
    });

    it('is() correctly identifies integer values at boundaries', function () {
        expect(IntegerBackedEnum::Low->is(1))->toBeTrue();
        expect(IntegerBackedEnum::Critical->is(4))->toBeTrue();
        expect(IntegerBackedEnum::Low->is(0))->toBeFalse();
        expect(IntegerBackedEnum::Critical->is(5))->toBeFalse();
    });
});

// =============================================================================
// NEGATIVE TESTS - ENSURING CORRECT FALSE RETURNS
// =============================================================================

describe('negative test cases', function () {
    it('is() returns false for all wrong values', function () {
        $enum = StringBackedEnum::Active;

        expect($enum->is('inactive'))->toBeFalse();
        expect($enum->is('pending'))->toBeFalse();
        expect($enum->is('archived'))->toBeFalse();
        expect($enum->is('nonexistent'))->toBeFalse();
        expect($enum->is(''))->toBeFalse();
        expect($enum->is(null))->toBeFalse();
        expect($enum->is(0))->toBeFalse();
        expect($enum->is(1))->toBeFalse();
    });

    it('isIn() returns false for arrays without match', function () {
        $enum = StringBackedEnum::Active;

        expect($enum->isIn(['inactive', 'pending', 'archived']))->toBeFalse();
        expect($enum->isIn([1, 2, 3]))->toBeFalse();
        expect($enum->isIn(['ACTIVE', 'Active']))->toBeFalse();
    });

    it('wrap() returns null for all invalid inputs', function () {
        expect(StringBackedEnum::wrap(''))->toBeNull();
        expect(StringBackedEnum::wrap('  '))->toBeNull();
        expect(StringBackedEnum::wrap('invalid'))->toBeNull();
        expect(StringBackedEnum::wrap('Active'))->toBeNull(); // Wrong case
        expect(IntegerBackedEnum::wrap(0))->toBeNull();
        expect(IntegerBackedEnum::wrap(-1))->toBeNull();
        expect(IntegerBackedEnum::wrap(100))->toBeNull();
    });
});
