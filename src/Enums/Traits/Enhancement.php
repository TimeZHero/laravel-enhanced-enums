<?php

declare(strict_types=1);

namespace TimeZHero\EnhancedEnums\Enums\Traits;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use ReflectionEnum;
use TimeZHero\EnhancedEnums\Enums\Attributes\CollectedBy;
use TimeZHero\EnhancedEnums\Enums\Attributes\TranslationStrategy;
use TimeZHero\EnhancedEnums\Enums\Translation;

use function Illuminate\Support\enum_value;

/**
 * Works on backed and pure enums. A pure enum has no backing value, so its
 * case name stands in wherever a value is needed.
 *
 * @mixin \UnitEnum
 */
trait Enhancement
{
    /**
     * @return list<string|int>
     */
    public static function values(): array
    {
        return array_map(enum_value(...), static::cases());
    }

    /**
     * @return list<string>
     */
    public static function names(): array
    {
        return array_column(static::cases(), 'name');
    }

    /**
     * Uses the collection class given by #[CollectedBy], if any.
     *
     * @return Collection<int, static>
     */
    public static function collect(): Collection
    {
        $collectionClass = static::resolveAttribute(CollectedBy::class)?->collectionClass ?? Collection::class;

        return new $collectionClass(static::cases());
    }

    /**
     * Labels keyed by value, in declaration order.
     *
     * @return Collection<string|int, string>
     */
    public static function toSelectList(): Collection
    {
        return new Collection(static::cases())
            ->mapWithKeys(fn (self $case): array => [enum_value($case) => $case->getLabel()]);
    }

    /**
     * A raw value matches a case when their string forms are identical, so 3
     * and '3' are interchangeable while '3.0', ' 3' and '03' match nothing.
     */
    public static function wrap(self|string|int|null $value): ?static
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof self) {
            return $value;
        }

        // tryFrom() throws on a non-numeric string for an int-backed enum and
        // coerces numeric strings loosely ('1.0' becomes 1).
        return array_find(
            static::cases(),
            fn (self $case): bool => (string) enum_value($case) === (string) $value,
        );
    }

    /**
     * The translation chosen by #[TranslationStrategy]; a case with no
     * translation under the Keys strategy falls back to its headlined name.
     */
    public function getLabel(): string
    {
        $value = (string) enum_value($this);
        $translatesValue = static::resolveAttribute(TranslationStrategy::class)?->strategy === Translation::Json;
        $group = Str::snake(class_basename(static::class));

        $key = $translatesValue ? $value : "enums.{$group}.{$value}";
        $fallback = $translatesValue ? $value : Str::headline($this->name);
        $label = __($key);

        // __() returns an array when the key names a whole translation group.
        if (!is_string($label)) {
            return $fallback;
        }

        if ($label === $key) {
            return $fallback;
        }

        return $label;
    }

    /**
     * Raw values are matched as in wrap().
     */
    public function is(self|string|int|null $value): bool
    {
        return static::wrap($value) === $this;
    }

    public function isNot(self|string|int|null $value): bool
    {
        return !$this->is($value);
    }

    /**
     * @param  iterable<self|string|int|null>  $haystack
     */
    public function isIn(iterable $haystack): bool
    {
        foreach ($haystack as $value) {
            if ($this->is($value)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  iterable<self|string|int|null>  $haystack
     */
    public function isNotIn(iterable $haystack): bool
    {
        return !$this->isIn($haystack);
    }

    /**
     * @template TAttribute of object
     *
     * @param  class-string<TAttribute>  $attributeClass
     * @return TAttribute|null
     */
    private static function resolveAttribute(string $attributeClass): ?object
    {
        static $resolved = [];

        if (!array_key_exists($attributeClass, $resolved)) {
            $resolved[$attributeClass] = array_first(
                new ReflectionEnum(static::class)->getAttributes($attributeClass)
            )?->newInstance();
        }

        return $resolved[$attributeClass];
    }
}
