<?php

use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerBackedEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\StringBackedEnum;

describe('wrap()', function () {
    it('returns same instance when given enum', function () {
        $original = StringBackedEnum::Active;

        expect(StringBackedEnum::wrap($original))->toBe($original);
    });

    it('converts valid string value to enum', function () {
        expect(StringBackedEnum::wrap('active'))
            ->toBeInstanceOf(StringBackedEnum::class)
            ->toBe(StringBackedEnum::Active);
    });

    it('converts valid integer value to enum', function () {
        expect(IntegerBackedEnum::wrap(3))
            ->toBeInstanceOf(IntegerBackedEnum::class)
            ->toBe(IntegerBackedEnum::High);
    });

    it('returns null for null value', function () {
        expect(StringBackedEnum::wrap(null))->toBeNull();
    });

    it('returns null for invalid string value', function () {
        expect(StringBackedEnum::wrap('nonexistent'))->toBeNull();
    });

    it('returns null for invalid integer value', function () {
        expect(IntegerBackedEnum::wrap(999))->toBeNull();
    });

    it('handles all valid string values', function () {
        expect(StringBackedEnum::wrap('active'))->toBe(StringBackedEnum::Active);
        expect(StringBackedEnum::wrap('inactive'))->toBe(StringBackedEnum::Inactive);
        expect(StringBackedEnum::wrap('pending'))->toBe(StringBackedEnum::Pending);
        expect(StringBackedEnum::wrap('archived'))->toBe(StringBackedEnum::Archived);
    });

    it('handles all valid integer values', function () {
        expect(IntegerBackedEnum::wrap(1))->toBe(IntegerBackedEnum::Low);
        expect(IntegerBackedEnum::wrap(2))->toBe(IntegerBackedEnum::Medium);
        expect(IntegerBackedEnum::wrap(3))->toBe(IntegerBackedEnum::High);
        expect(IntegerBackedEnum::wrap(4))->toBe(IntegerBackedEnum::Critical);
    });

    it('is idempotent for enum instances', function () {
        $original = StringBackedEnum::Active;
        $firstWrap = StringBackedEnum::wrap($original);
        $secondWrap = StringBackedEnum::wrap($firstWrap);

        expect($firstWrap)->toBe($original);
        expect($secondWrap)->toBe($original);
    });

    it('returns null for empty string', function () {
        expect(StringBackedEnum::wrap(''))->toBeNull();
    });

    it('returns null for zero when not valid', function () {
        expect(IntegerBackedEnum::wrap(0))->toBeNull();
    });

    it('handles case sensitive string values', function () {
        // 'Active' != 'active' - case matters
        expect(StringBackedEnum::wrap('Active'))->toBeNull();
    });
});
