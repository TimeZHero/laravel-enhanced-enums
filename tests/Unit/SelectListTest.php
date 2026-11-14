<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use TimeZHero\EnhancedEnums\Tests\Fixtures\EnumWithCustomCollection;
use TimeZHero\EnhancedEnums\Tests\Fixtures\IntegerEnumWithZero;
use TimeZHero\EnhancedEnums\Tests\Fixtures\PureEnum;
use TimeZHero\EnhancedEnums\Tests\Fixtures\StringBackedEnum;

describe('toSelectList()', function () {
    it('maps values to labels in declaration order', function () {
        expect(StringBackedEnum::toSelectList()->all())->toBe([
            'active' => 'Active',
            'inactive' => 'Inactive',
            'pending' => 'Pending',
            'archived' => 'Archived',
        ]);
    });

    it('keeps integer keys, zero included', function () {
        expect(IntegerEnumWithZero::toSelectList()->all())->toBe([
            0 => 'None',
            1 => 'One',
            2 => 'Two',
        ]);
    });

    it('keys a pure enum by case name', function () {
        expect(PureEnum::toSelectList()->all())->toBe([
            'Draft' => 'Draft Document',
            'InReview' => 'In Review',
        ]);
    });

    it('follows the current locale', function () {
        app()->setLocale('it');

        expect(StringBackedEnum::toSelectList()->get('active'))->toBe('Attivo');
    });

    it('returns a base collection even when #[CollectedBy] is set', function () {
        expect(EnumWithCustomCollection::toSelectList()::class)->toBe(Collection::class);
    });
});
