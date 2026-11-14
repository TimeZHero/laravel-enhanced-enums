<?php

declare(strict_types=1);

use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerBackedEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerEnumWithZero;
use TimeZHero\EnhancedEnums\Tests\Fixtures\PureEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\SpecialCharacterEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\StringBackedEnum;

describe('is() and isNot()', function () {
    it('matches the same case, its backing value, and the other scalar form of it', function (mixed $case, mixed $value) {
        expect($case->is($value))->toBeTrue()
            ->and($case->isNot($value))->toBeFalse();
    })->with([
        'same case' => [StringBackedEnum::Active, StringBackedEnum::Active],
        'string value' => [StringBackedEnum::Active, 'active'],
        'integer value' => [IntegerBackedEnum::High, 3],
        'integer as string' => [IntegerBackedEnum::High, '3'],
        'zero' => [IntegerEnumWithZero::None, 0],
        'zero as string' => [IntegerEnumWithZero::None, '0'],
        'digits as integer' => [SpecialCharacterEnum::NumericString, 123],
        'value with a space' => [SpecialCharacterEnum::WithSpace, 'has space'],
        'pure case' => [PureEnum::Draft, PureEnum::Draft],
        'pure case name' => [PureEnum::Draft, 'Draft'],
    ]);

    it('does not match anything else', function (mixed $case, mixed $value) {
        expect($case->is($value))->toBeFalse()
            ->and($case->isNot($value))->toBeTrue();
    })->with([
        'null' => [StringBackedEnum::Active, null],
        'another case' => [StringBackedEnum::Active, StringBackedEnum::Inactive],
        'another value' => [StringBackedEnum::Active, 'inactive'],
        'different letter case' => [StringBackedEnum::Active, 'Active'],
        'empty string' => [StringBackedEnum::Active, ''],
        'zero against null' => [IntegerEnumWithZero::None, null],
        'zero against empty string' => [IntegerEnumWithZero::None, ''],
        'another integer' => [IntegerBackedEnum::High, 1],
        'non-numeric string' => [IntegerBackedEnum::Low, 'abc'],
        'float-like string' => [IntegerBackedEnum::Low, '1.0'],
        'padded string' => [IntegerBackedEnum::Low, ' 1'],
        'leading zero' => [IntegerBackedEnum::Low, '01'],
        'exponent form of a string value' => [SpecialCharacterEnum::NumericString, '1.23e2'],
        'another pure case' => [PureEnum::Draft, PureEnum::InReview],
    ]);
});

describe('isIn() and isNotIn()', function () {
    it('finds the case among cases, raw values, or a mix', function (iterable $haystack) {
        expect(StringBackedEnum::Active->isIn($haystack))->toBeTrue()
            ->and(StringBackedEnum::Active->isNotIn($haystack))->toBeFalse();
    })->with([
        'cases' => [[StringBackedEnum::Pending, StringBackedEnum::Active]],
        'raw values' => [['pending', 'active']],
        'mixed with null' => [[null, StringBackedEnum::Pending, 'active']],
        'collection' => [fn () => collect([StringBackedEnum::Active])],
        'iterator' => [fn () => new ArrayIterator(['active'])],
        'generator' => [fn () => (fn () => yield 'active')()],
    ]);

    it('reports absence', function (iterable $haystack) {
        expect(StringBackedEnum::Active->isIn($haystack))->toBeFalse()
            ->and(StringBackedEnum::Active->isNotIn($haystack))->toBeTrue();
    })->with([
        'empty array' => [[]],
        'other cases' => [[StringBackedEnum::Inactive, StringBackedEnum::Pending]],
        'other values' => [['inactive', null, '']],
        'empty iterator' => [fn () => new ArrayIterator([])],
    ]);

    it('stops reading the haystack at the first match', function () {
        $consumed = 0;
        $haystack = (function () use (&$consumed) {
            foreach (['active', 'pending', 'archived'] as $value) {
                $consumed++;

                yield $value;
            }
        })();

        expect(StringBackedEnum::Active->isIn($haystack))->toBeTrue()
            ->and($consumed)->toBe(1);
    });

    it('finds integer and pure cases', function () {
        expect(IntegerEnumWithZero::None->isIn([1, 0]))->toBeTrue()
            ->and(PureEnum::InReview->isIn(['Draft', PureEnum::InReview]))->toBeTrue();
    });
});
