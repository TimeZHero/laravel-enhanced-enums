<?php

use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerBackedEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\StringBackedEnum;

describe('is()', function () {
    it('returns true when comparing same enum instance', function () {
        expect(StringBackedEnum::Active->is(StringBackedEnum::Active))->toBeTrue();
    });

    it('returns true when comparing with matching string value', function () {
        expect(StringBackedEnum::Active->is('active'))->toBeTrue();
    });

    it('returns true when comparing with matching integer value', function () {
        expect(IntegerBackedEnum::High->is(3))->toBeTrue();
    });

    it('returns true when comparing integer enum with numeric string (type coercion)', function () {
        // Uses loose comparison (==) for consistency with tryFrom() behavior
        expect(IntegerBackedEnum::High->is('3'))->toBeTrue();
        expect(IntegerBackedEnum::Low->is('1'))->toBeTrue();
    });

    it('returns false when comparing different enum cases', function () {
        expect(StringBackedEnum::Active->is(StringBackedEnum::Inactive))->toBeFalse();
    });

    it('returns false when comparing with non-matching string value', function () {
        expect(StringBackedEnum::Active->is('inactive'))->toBeFalse();
    });

    it('returns false when comparing with non-matching integer value', function () {
        expect(IntegerBackedEnum::High->is(1))->toBeFalse();
    });

    it('returns false when comparing with null', function () {
        expect(StringBackedEnum::Active->is(null))->toBeFalse();
    });

    it('returns false when comparing with invalid string', function () {
        expect(StringBackedEnum::Active->is('nonexistent'))->toBeFalse();
    });
});

describe('isNot()', function () {
    it('returns false when comparing same enum instance', function () {
        expect(StringBackedEnum::Active->isNot(StringBackedEnum::Active))->toBeFalse();
    });

    it('returns false when comparing with matching string value', function () {
        expect(StringBackedEnum::Active->isNot('active'))->toBeFalse();
    });

    it('returns true when comparing different enum cases', function () {
        expect(StringBackedEnum::Active->isNot(StringBackedEnum::Inactive))->toBeTrue();
    });

    it('returns true when comparing with non-matching string value', function () {
        expect(StringBackedEnum::Active->isNot('inactive'))->toBeTrue();
    });

    it('returns true when comparing with null', function () {
        expect(StringBackedEnum::Active->isNot(null))->toBeTrue();
    });
});

describe('isIn()', function () {
    it('returns true when enum is in array of enums', function () {
        expect(StringBackedEnum::Active->isIn([
            StringBackedEnum::Active,
            StringBackedEnum::Pending,
        ]))->toBeTrue();
    });

    it('returns true when enum is in array of string values', function () {
        expect(StringBackedEnum::Active->isIn(['active', 'pending']))->toBeTrue();
    });

    it('returns true when enum is in array of integer values', function () {
        expect(IntegerBackedEnum::High->isIn([2, 3, 4]))->toBeTrue();
    });

    it('returns true when enum is in mixed array', function () {
        expect(StringBackedEnum::Active->isIn([
            StringBackedEnum::Pending,
            'active',
        ]))->toBeTrue();
    });

    it('returns false when enum is not in array', function () {
        expect(StringBackedEnum::Active->isIn([
            StringBackedEnum::Inactive,
            StringBackedEnum::Pending,
        ]))->toBeFalse();
    });

    it('returns false for empty array', function () {
        expect(StringBackedEnum::Active->isIn([]))->toBeFalse();
    });

    it('works with collection', function () {
        $collection = collect([
            StringBackedEnum::Active,
            StringBackedEnum::Pending,
        ]);

        expect(StringBackedEnum::Active->isIn($collection))->toBeTrue();
    });

    it('works with generator', function () {
        $generator = (function () {
            yield StringBackedEnum::Active;
            yield StringBackedEnum::Pending;
        })();

        expect(StringBackedEnum::Active->isIn($generator))->toBeTrue();
    });
});

describe('isNotIn()', function () {
    it('returns false when enum is in array', function () {
        expect(StringBackedEnum::Active->isNotIn([
            StringBackedEnum::Active,
            StringBackedEnum::Pending,
        ]))->toBeFalse();
    });

    it('returns true when enum is not in array', function () {
        expect(StringBackedEnum::Active->isNotIn([
            StringBackedEnum::Inactive,
            StringBackedEnum::Pending,
        ]))->toBeTrue();
    });

    it('returns true for empty array', function () {
        expect(StringBackedEnum::Active->isNotIn([]))->toBeTrue();
    });

    it('works with string values', function () {
        expect(StringBackedEnum::Active->isNotIn(['inactive', 'pending']))->toBeTrue();
        expect(StringBackedEnum::Active->isNotIn(['active', 'pending']))->toBeFalse();
    });
});
