<?php

declare(strict_types=1);

use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerBackedEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerEnumWithZero;
use TimeZHero\EnhancedEnums\Tests\Fixtures\PureEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\SpecialCharacterEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\StringBackedEnum;

describe('wrap()', function () {
    it('returns null for null', function () {
        expect(StringBackedEnum::wrap(null))->toBeNull();
    });

    it('returns the same instance when given a case', function () {
        expect(StringBackedEnum::wrap(StringBackedEnum::Active))->toBe(StringBackedEnum::Active);
    });

    it('converts every backing value to its case', function (string $enumClass) {
        foreach ($enumClass::cases() as $case) {
            expect($enumClass::wrap($case->value))->toBe($case);
        }
    })->with([
        StringBackedEnum::class,
        IntegerBackedEnum::class,
        IntegerEnumWithZero::class,
        SpecialCharacterEnum::class,
    ]);

    it('converts a canonical integer string on an integer-backed enum', function () {
        expect(IntegerBackedEnum::wrap('3'))->toBe(IntegerBackedEnum::High)
            ->and(IntegerEnumWithZero::wrap('0'))->toBe(IntegerEnumWithZero::None);
    });

    it('converts an integer to a string-backed case with the same digits', function () {
        expect(SpecialCharacterEnum::wrap(123))->toBe(SpecialCharacterEnum::NumericString);
    });

    it('converts a case name on a pure enum', function () {
        expect(PureEnum::wrap('InReview'))->toBe(PureEnum::InReview);
    });

    it('returns null for an unknown string', function (string $value) {
        expect(StringBackedEnum::wrap($value))->toBeNull();
    })->with(['nonexistent', '', 'Active', ' active', 'active ']);

    it('returns null for an unknown integer', function (int $value) {
        expect(IntegerBackedEnum::wrap($value))->toBeNull();
    })->with([0, -1, 5, PHP_INT_MAX]);

    it('returns null instead of throwing for non-canonical strings on an integer-backed enum', function (string $value) {
        expect(IntegerBackedEnum::wrap($value))->toBeNull();
    })->with(['abc', '', '1.0', ' 1', '01', '+1', '1e0']);

    it('does not treat numeric-looking strings as equal on a string-backed enum', function (string $value) {
        expect(SpecialCharacterEnum::wrap($value))->toBeNull();
    })->with(['1.23e2', '123.0', ' 123', '0123']);

    it('does not match a backing value against a pure enum case name loosely', function () {
        expect(PureEnum::wrap('draft'))->toBeNull();
    });
});
