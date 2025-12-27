<?php

namespace TimeZHero\EnhancedEnums\Enums\Traits;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use ReflectionEnum;
use TimeZHero\EnhancedEnums\Enums\Attributes\CollectedBy;
use TimeZHero\EnhancedEnums\Enums\Attributes\TranslationStrategy;

/**
 * Enhanced functionality for PHP backed enums.
 *
 * This trait provides utility methods for working with enums, including
 * value extraction, comparison operations, and collection support.
 *
 * @mixin \BackedEnum
 */
trait Enhancement
{
    /**
     * Get all backing values of the enum cases.
     *
     * @return array<int, string|int>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get all names of the enum cases.
     *
     * @return array<int, string>
     */
    public static function names(): array
    {
        return array_column(self::cases(), 'name');
    }

    /**
     * Get the human-readable label for this enum case.
     *
     * Uses the #[TranslationStrategy] attribute to determine translation method:
     * - 'keys' (default): Looks for enums.{snake_case_class}.{value}
     * - 'json': Uses JSON translations directly with __($this->value)
     *
     * Falls back to the backing value if no translation exists.
     *
     * Override this method in your enum to provide custom labels.
     *
     * @return string The display label for this enum case
     */
    public function getLabel(): string
    {
        $strategy = static::resolveTranslationStrategy();
        $value = (string) $this->value;

        if ($strategy === TranslationStrategy::JSON) {
            return __($value);
        }

        // Default: keys strategy
        $translationNamespace = Str::snake(class_basename(static::class));
        $key = "enums.{$translationNamespace}.{$value}";

        return __($key);
    }

    /**
     * Resolve the translation strategy for this enum.
     *
     * @return string The translation strategy ('keys' or 'json')
     */
    protected static function resolveTranslationStrategy(): string
    {
        $reflection = new ReflectionEnum(static::class);

        $attributes = $reflection->getAttributes(TranslationStrategy::class);

        if (empty($attributes)) {
            return TranslationStrategy::KEYS;
        }

        /** @var TranslationStrategy $strategy */
        $strategy = array_first($attributes)?->newInstance();

        return $strategy->strategy;
    }

    /**
     * Get the enum cases as a key-value array for select options.
     *
     * Returns a collection keyed by the enum value, with labels as values.
     * Useful for populating HTML select dropdowns or similar UI components.
     *
     * @return Collection<string|int, string>
     */
    public static function toSelectList(): Collection
    {
        return static::collect()
            ->sortBy('value', SORT_NATURAL)
            ->keyBy('value')
            ->map(fn (self $case): string => $case->getLabel());
    }

    /**
     * Check whether the given value equals this enum case.
     *
     * Accepts either an enum instance or a raw backing value for comparison.
     * Uses loose comparison (==) to allow type coercion between string and int,
     * consistent with PHP 8.5's BackedEnum::tryFrom() behavior.
     *
     * @param  self|string|int|null  $value  The value to compare against
     * @return bool True if the values match, false otherwise
     */
    public function is(self|string|int|null $value): bool
    {
        if (is_null($value)) {
            return false;
        }

        if ($value instanceof self) {
            return $this->value === $value->value;
        }

        return $this->value == $value;
    }

    /**
     * Check whether the given value does not equal this enum case.
     *
     * @param  self|string|int|null  $value  The value to compare against
     * @return bool True if the values do not match, false otherwise
     */
    public function isNot(self|string|int|null $value): bool
    {
        return !$this->is($value);
    }

    /**
     * Check whether this enum case exists within the given iterable.
     *
     * Accepts an array or Collection of enum instances or raw backing values.
     *
     * @param  iterable<self|string|int>  $haystack  The iterable to search within
     * @return bool True if this enum case is found, false otherwise
     */
    public function isIn(iterable $haystack): bool
    {
        foreach ($haystack as $item) {
            if ($this->is($item)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check whether this enum case does not exist within the given iterable.
     *
     * @param  iterable<self|string|int>  $haystack  The iterable to search within
     * @return bool True if this enum case is not found, false otherwise
     */
    public function isNotIn(iterable $haystack): bool
    {
        return !$this->isIn($haystack);
    }

    /**
     * Wrap a raw value into an enum instance.
     *
     * If the value is already an enum instance, it is returned as-is.
     * If it's a string or int, attempts to create the enum via tryFrom().
     * Returns null if the value cannot be converted.
     *
     * @param  self|string|int|null  $value  The value to wrap
     * @return static|null The enum instance, or null if conversion fails
     */
    public static function wrap(self|string|int|null $value): ?static
    {
        if (is_null($value)) {
            return null;
        }

        if ($value instanceof self) {
            return $value;
        }

        return static::tryFrom($value);
    }

    /**
     * Collect all enum cases into a collection.
     *
     * Uses the collection class specified by the #[CollectedBy] attribute,
     * or falls back to Laravel's Collection.
     *
     * Note: When using #[CollectedBy], the actual return type will be the specified
     * custom collection class (which must extend Collection).
     *
     * @return Collection<int, static> The collection of enum cases
     */
    public static function collect(): Collection
    {
        $cases = static::cases();

        $collectionClass = static::resolveCollectionClass();

        if ($collectionClass !== null) {
            return new $collectionClass($cases);
        }

        return collect($cases);
    }

    /**
     * Resolve the collection class to use for this enum.
     *
     * Checks for the #[CollectedBy] attribute on the enum class.
     *
     * @return class-string<Collection>|null The collection class name, or null to use default
     */
    protected static function resolveCollectionClass(): ?string
    {
        $reflection = new ReflectionEnum(static::class);

        $attributes = $reflection->getAttributes(CollectedBy::class);

        if (empty($attributes)) {
            return null;
        }

        /** @var CollectedBy $collectedBy */
        $collectedBy = array_first($attributes)?->newInstance();

        return $collectedBy->collectionClass;
    }
}
