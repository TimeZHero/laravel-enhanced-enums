<?php

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use TimeZHero\EnhancedEnums\Tests\Fixtures\EnumWithCustomCollection;
use TimeZHero\EnhancedEnums\Tests\Fixtures\EnumWithJsonTranslation;
use TimeZHero\EnhancedEnums\Tests\Fixtures\StringBackedEnum;

beforeEach(function () {
    App::setLocale('en');
});

describe('form select workflow', function () {
    it('provides complete workflow for form select with translations', function () {
        $options = StringBackedEnum::toSelectList();

        expect($options)->toBeInstanceOf(Collection::class);

        // Build the HTML select
        $html = '<select name="status">';
        foreach ($options as $value => $label) {
            $html .= sprintf('<option value="%s">%s</option>', $value, $label);
        }
        $html .= '</select>';

        expect($html)
            ->toContain('value="active">Active</option>')
            ->toContain('value="inactive">Inactive</option>');
    });
});

describe('locale switching', function () {
    it('affects all translated content', function () {
        App::setLocale('en');
        $englishList = StringBackedEnum::toSelectList();

        App::setLocale('it');
        $italianList = StringBackedEnum::toSelectList();

        // Labels should be different
        expect($englishList->get('active'))->toBe('Active');
        expect($italianList->get('active'))->toBe('Attivo');

        // But keys (values) remain the same
        expect($englishList->has('active'))->toBeTrue();
        expect($italianList->has('active'))->toBeTrue();
    });
});

describe('wrap and compare workflow', function () {
    it('handles user input correctly', function () {
        $userInput = 'active';

        $enum = StringBackedEnum::wrap($userInput);

        expect($enum)
            ->not->toBeNull()
            ->and($enum->is(StringBackedEnum::Active))->toBeTrue()
            ->and($enum->is('active'))->toBeTrue();

        $allowedStatuses = [StringBackedEnum::Active, StringBackedEnum::Pending];
        expect($enum->isIn($allowedStatuses))->toBeTrue();
    });

    it('handles invalid input', function () {
        $invalidInput = 'unknown_status';

        $enum = StringBackedEnum::wrap($invalidInput);

        expect($enum)->toBeNull();

        // Null values should always return false for comparisons
        $existingEnum = StringBackedEnum::Active;
        expect($existingEnum->is(null))->toBeFalse();
        expect($existingEnum->isNot(null))->toBeTrue();
    });
});

describe('custom collection', function () {
    it('enables domain-specific queries', function () {
        $collection = EnumWithCustomCollection::collect();

        $activeOnly = $collection->active();

        expect($activeOnly)
            ->toHaveCount(1)
            ->toContain(EnumWithCustomCollection::Active);

        // Standard collection methods still work
        $pending = $collection->filter(fn ($case) => $case->value === 'pending');
        expect($pending)->toHaveCount(1);
    });
});

describe('validation rules', function () {
    it('values can be used for Laravel validation', function () {
        $validValues = StringBackedEnum::values();

        $validationRule = 'in:'.implode(',', $validValues);

        expect($validationRule)->toBe('in:active,inactive,pending,archived');
    });
});

describe('business logic filtering', function () {
    it('collect can filter by business logic', function () {
        $actionable = StringBackedEnum::collect()
            ->filter(fn ($case) => in_array($case, [
                StringBackedEnum::Active,
                StringBackedEnum::Pending,
            ]));

        expect($actionable)->toHaveCount(2);

        $selectList = $actionable
            ->keyBy('value')
            ->map(fn ($case) => $case->getLabel());

        expect($selectList)
            ->toHaveCount(2)
            ->and($selectList->get('active'))->toBe('Active')
            ->and($selectList->get('pending'))->toBe('Pending');
    });
});

describe('JSON translation strategy', function () {
    it('works end to end', function () {
        App::setLocale('en');
        expect(EnumWithJsonTranslation::Active->getLabel())->toBe('Active Status (Translated)');

        App::setLocale('it');
        expect(EnumWithJsonTranslation::Active->getLabel())->toBe('Stato Attivo');
    });
});

describe('dynamic filtering', function () {
    it('isIn works with dynamically filtered collection', function () {
        $allowedStatuses = StringBackedEnum::collect()
            ->filter(fn ($case) => $case !== StringBackedEnum::Archived);

        expect(StringBackedEnum::Pending->isIn($allowedStatuses))->toBeTrue();
        expect(StringBackedEnum::Archived->isIn($allowedStatuses))->toBeFalse();
    });
});

describe('JSON serialization', function () {
    it('enum can be serialized to JSON', function () {
        $cases = StringBackedEnum::collect();

        $json = $cases->map(fn ($case) => [
            'value' => $case->value,
            'name' => $case->name,
            'label' => $case->getLabel(),
        ])->values()->toJson();

        $decoded = json_decode($json, true);

        expect($decoded)
            ->toHaveCount(4)
            ->and($decoded[0]['value'])->toBe('active')
            ->and($decoded[0]['name'])->toBe('Active')
            ->and($decoded[0]['label'])->toBe('Active');
    });
});

describe('comparison consistency', function () {
    it('is consistent across methods', function () {
        $enum = StringBackedEnum::Active;

        // All these should be equivalent
        expect($enum->is(StringBackedEnum::Active))->toBeTrue();
        expect($enum->is('active'))->toBeTrue();
        expect($enum->isIn([StringBackedEnum::Active]))->toBeTrue();
        expect($enum->isIn(['active']))->toBeTrue();

        // And the negations
        expect($enum->isNot(StringBackedEnum::Active))->toBeFalse();
        expect($enum->isNot('active'))->toBeFalse();
        expect($enum->isNotIn([StringBackedEnum::Active]))->toBeFalse();
        expect($enum->isNotIn(['active']))->toBeFalse();
    });
});
