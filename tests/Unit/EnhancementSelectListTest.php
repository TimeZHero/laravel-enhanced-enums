<?php

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerBackedEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\MultiDigitIntegerEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\SingleCaseEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\StringBackedEnum;

beforeEach(function () {
    App::setLocale('en');
});

describe('toSelectList()', function () {
    it('returns collection', function () {
        expect(StringBackedEnum::toSelectList())->toBeInstanceOf(Collection::class);
    });

    it('is keyed by value', function () {
        $selectList = StringBackedEnum::toSelectList();

        expect($selectList->has('active'))->toBeTrue();
        expect($selectList->has('inactive'))->toBeTrue();
        expect($selectList->has('pending'))->toBeTrue();
        expect($selectList->has('archived'))->toBeTrue();
    });

    it('contains labels as values', function () {
        $selectList = StringBackedEnum::toSelectList();

        expect($selectList->get('active'))->toBe('Active');
        expect($selectList->get('inactive'))->toBe('Inactive');
        expect($selectList->get('pending'))->toBe('Pending');
        expect($selectList->get('archived'))->toBe('Archived');
    });

    it('is sorted alphabetically by value', function () {
        $selectList = StringBackedEnum::toSelectList();
        $keys = $selectList->keys()->all();

        expect($keys)->toBe(['active', 'archived', 'inactive', 'pending']);
    });

    it('works with integer-backed enum', function () {
        $selectList = IntegerBackedEnum::toSelectList();

        expect($selectList)
            ->toHaveCount(4)
            ->and($selectList->has(1))->toBeTrue()
            ->and($selectList->has(2))->toBeTrue()
            ->and($selectList->has(3))->toBeTrue()
            ->and($selectList->has(4))->toBeTrue();
    });

    it('works with single case enum', function () {
        $selectList = SingleCaseEnum::toSelectList();

        expect($selectList)
            ->toHaveCount(1)
            ->and($selectList->has('only'))->toBeTrue()
            ->and($selectList->get('only'))->toBe('The Only One');
    });

    it('respects locale', function () {
        App::setLocale('it');

        $selectList = StringBackedEnum::toSelectList();

        expect($selectList->get('active'))->toBe('Attivo');
        expect($selectList->get('inactive'))->toBe('Inattivo');
    });

    it('can be converted to array', function () {
        $array = StringBackedEnum::toSelectList()->all();

        expect($array)
            ->toBeArray()
            ->toHaveKey('active')
            ->toHaveKey('inactive');
    });

    it('is suitable for HTML select', function () {
        $selectList = StringBackedEnum::toSelectList();

        $options = [];
        foreach ($selectList as $value => $label) {
            $options[] = sprintf('<option value="%s">%s</option>', $value, $label);
        }

        expect($options)
            ->toHaveCount(4)
            ->toContain('<option value="active">Active</option>');
    });

    it('can be filtered', function () {
        $filtered = StringBackedEnum::toSelectList()
            ->filter(fn ($label, $value) => in_array($value, ['active', 'pending']));

        expect($filtered)
            ->toHaveCount(2)
            ->and($filtered->has('active'))->toBeTrue()
            ->and($filtered->has('pending'))->toBeTrue()
            ->and($filtered->has('inactive'))->toBeFalse();
    });

    it('all values are strings', function () {
        $selectList = StringBackedEnum::toSelectList();

        foreach ($selectList as $label) {
            expect($label)->toBeString();
        }
    });

    it('uses natural sort order for multi-digit integer values', function () {
        $selectList = MultiDigitIntegerEnum::toSelectList();
        $keys = $selectList->keys()->all();

        // With SORT_NATURAL: 1, 2, 10, 20, 100 (correct numerical order)
        // With SORT_STRING: 1, 10, 100, 2, 20 (incorrect lexicographical order)
        expect($keys)->toBe([1, 2, 10, 20, 100]);
    });

    it('preserves numerical sort order for integer-backed enums', function () {
        $selectList = IntegerBackedEnum::toSelectList();
        $keys = $selectList->keys()->all();

        // Should be sorted numerically: 1, 2, 3, 4
        expect($keys)->toBe([1, 2, 3, 4]);
    });
});
