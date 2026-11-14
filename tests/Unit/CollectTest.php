<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use TimeZHero\EnhancedEnums\Tests\Fixtures\CustomEnumCollection;
use TimeZHero\EnhancedEnums\Tests\Fixtures\EnumWithCustomCollection;
use TimeZHero\EnhancedEnums\Tests\Fixtures\PureEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\StringBackedEnum;

describe('collect()', function () {
    it('returns a base collection of every case in declaration order', function () {
        $collection = StringBackedEnum::collect();

        expect($collection::class)->toBe(Collection::class)
            ->and($collection->all())->toBe(StringBackedEnum::cases());
    });

    it('returns a new collection on every call', function () {
        expect(StringBackedEnum::collect())->not->toBe(StringBackedEnum::collect());
    });

    it('collects the cases of a pure enum', function () {
        expect(PureEnum::collect()->all())->toBe(PureEnum::cases());
    });

    it('uses the collection class given by #[CollectedBy]', function () {
        $collection = EnumWithCustomCollection::collect();

        expect($collection)->toBeInstanceOf(CustomEnumCollection::class)
            ->and($collection->all())->toBe(EnumWithCustomCollection::cases())
            ->and($collection->active()->all())->toBe([EnumWithCustomCollection::Active]);
    });

    it('keeps resolving the same collection class on repeated calls', function () {
        EnumWithCustomCollection::collect();

        expect(EnumWithCustomCollection::collect())->toBeInstanceOf(CustomEnumCollection::class);
    });
});
