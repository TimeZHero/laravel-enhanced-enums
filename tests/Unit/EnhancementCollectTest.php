<?php

use Illuminate\Support\Collection;
use TimeZHero\EnhancedEnums\Tests\Fixtures\CustomEnumCollection;
use TimeZHero\EnhancedEnums\Tests\Fixtures\EnumWithCustomCollection;
use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerBackedEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\SingleCaseEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\StringBackedEnum;

describe('collect()', function () {
    it('returns collection instance', function () {
        expect(StringBackedEnum::collect())->toBeInstanceOf(Collection::class);
    });

    it('contains all enum cases', function () {
        $collection = StringBackedEnum::collect();

        expect($collection)
            ->toHaveCount(4)
            ->toContain(StringBackedEnum::Active)
            ->toContain(StringBackedEnum::Inactive)
            ->toContain(StringBackedEnum::Pending)
            ->toContain(StringBackedEnum::Archived);
    });

    it('preserves enum order', function () {
        $collection = StringBackedEnum::collect();

        expect($collection->get(0))->toBe(StringBackedEnum::Active);
        expect($collection->get(1))->toBe(StringBackedEnum::Inactive);
        expect($collection->get(2))->toBe(StringBackedEnum::Pending);
        expect($collection->get(3))->toBe(StringBackedEnum::Archived);
    });

    it('works with integer-backed enum', function () {
        $collection = IntegerBackedEnum::collect();

        expect($collection)
            ->toHaveCount(4)
            ->toContain(IntegerBackedEnum::Low)
            ->toContain(IntegerBackedEnum::Medium)
            ->toContain(IntegerBackedEnum::High)
            ->toContain(IntegerBackedEnum::Critical);
    });

    it('works with single case enum', function () {
        $collection = SingleCaseEnum::collect();

        expect($collection)
            ->toHaveCount(1)
            ->toContain(SingleCaseEnum::Only);
    });

    it('can be chained with collection methods', function () {
        $filtered = StringBackedEnum::collect()
            ->filter(fn ($case) => in_array($case->value, ['active', 'pending']));

        expect($filtered)
            ->toHaveCount(2)
            ->toContain(StringBackedEnum::Active)
            ->toContain(StringBackedEnum::Pending);
    });

    it('uses custom collection when attribute present', function () {
        expect(EnumWithCustomCollection::collect())
            ->toBeInstanceOf(CustomEnumCollection::class);
    });

    it('custom collection has custom methods available', function () {
        $collection = EnumWithCustomCollection::collect();

        expect($collection->isCustomCollection())->toBeTrue();

        $active = $collection->active();
        expect($active)
            ->toHaveCount(1)
            ->toContain(EnumWithCustomCollection::Active);
    });

    it('enum without CollectedBy uses default collection', function () {
        $collection = StringBackedEnum::collect();

        expect($collection)
            ->toBeInstanceOf(Collection::class)
            ->not->toBeInstanceOf(CustomEnumCollection::class);
    });

    it('values can be extracted', function () {
        $values = StringBackedEnum::collect()->pluck('value')->all();

        expect($values)->toBe(['active', 'inactive', 'pending', 'archived']);
    });

    it('names can be extracted', function () {
        $names = StringBackedEnum::collect()->pluck('name')->all();

        expect($names)->toBe(['Active', 'Inactive', 'Pending', 'Archived']);
    });

    it('can be mapped to associative array', function () {
        $mapped = StringBackedEnum::collect()
            ->mapWithKeys(fn ($case) => [$case->value => $case->name])
            ->all();

        expect($mapped)->toBe([
            'active' => 'Active',
            'inactive' => 'Inactive',
            'pending' => 'Pending',
            'archived' => 'Archived',
        ]);
    });
});
