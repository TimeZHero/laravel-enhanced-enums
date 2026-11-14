<?php

declare(strict_types=1);

use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerEnumWithZero;
use TimeZHero\EnhancedEnums\Tests\Fixtures\PureEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\StringBackedEnum;

describe('values()', function () {
    it('returns string backing values in declaration order', function () {
        expect(StringBackedEnum::values())->toBe(['active', 'inactive', 'pending', 'archived']);
    });

    it('returns integer backing values as integers, zero included', function () {
        expect(IntegerEnumWithZero::values())->toBe([0, 1, 2]);
    });

    it('returns case names for a pure enum', function () {
        expect(PureEnum::values())->toBe(['Draft', 'InReview']);
    });
});

describe('names()', function () {
    it('returns case names in declaration order', function () {
        expect(StringBackedEnum::names())->toBe(['Active', 'Inactive', 'Pending', 'Archived']);
    });

    it('returns case names for a pure enum', function () {
        expect(PureEnum::names())->toBe(['Draft', 'InReview']);
    });
});
