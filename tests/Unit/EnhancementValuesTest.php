<?php

use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerBackedEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\SingleCaseEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\StringBackedEnum;

describe('values()', function () {
    it('returns all values for string-backed enum', function () {
        $values = StringBackedEnum::values();

        expect($values)
            ->toBeArray()
            ->toHaveCount(4)
            ->toContain('active', 'inactive', 'pending', 'archived');
    });

    it('returns all values for integer-backed enum', function () {
        $values = IntegerBackedEnum::values();

        expect($values)
            ->toBeArray()
            ->toHaveCount(4)
            ->toContain(1, 2, 3, 4);
    });

    it('returns single value for single case enum', function () {
        expect(SingleCaseEnum::values())
            ->toHaveCount(1)
            ->toBe(['only']);
    });

    it('preserves order of enum definition', function () {
        expect(StringBackedEnum::values())
            ->toBe(['active', 'inactive', 'pending', 'archived']);
    });
});

describe('names()', function () {
    it('returns all names for string-backed enum', function () {
        $names = StringBackedEnum::names();

        expect($names)
            ->toBeArray()
            ->toHaveCount(4)
            ->toContain('Active', 'Inactive', 'Pending', 'Archived');
    });

    it('returns all names for integer-backed enum', function () {
        $names = IntegerBackedEnum::names();

        expect($names)
            ->toBeArray()
            ->toHaveCount(4)
            ->toContain('Low', 'Medium', 'High', 'Critical');
    });

    it('returns single name for single case enum', function () {
        expect(SingleCaseEnum::names())
            ->toHaveCount(1)
            ->toBe(['Only']);
    });

    it('preserves order of enum definition', function () {
        expect(StringBackedEnum::names())
            ->toBe(['Active', 'Inactive', 'Pending', 'Archived']);
    });
});
