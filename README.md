# Laravel Enhanced Enums

[![Tests](https://github.com/TimeZHero/laravel-enhanced-enums/actions/workflows/tests.yml/badge.svg)](https://github.com/TimeZHero/laravel-enhanced-enums/actions/workflows/tests.yml) [![Lint](https://github.com/TimeZHero/laravel-enhanced-enums/actions/workflows/lint.yml/badge.svg)](https://github.com/TimeZHero/laravel-enhanced-enums/actions/workflows/lint.yml)

A powerful trait and attribute-based toolkit for supercharging PHP backed enums in Laravel applications.

## Requirements

- PHP 8.5+
- Laravel 12.0+

## Installation

Install the package via Composer:

```bash
composer require timezhero/enhanced-enums
```

## Usage

Add the `Enhancement` trait to any backed enum to unlock powerful utilities:

```php
<?php

namespace App\Enums;

use TimeZHero\EnhancedEnums\Enums\Traits\Enhancement;

enum OrderStatus: string
{
    use Enhancement;

    case Pending = 'pending';
    case Processing = 'processing';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';
}
```

### Available Methods

- [`values()`](#values) — Get all enum values
- [`names()`](#names) — Get all enum case names
- [`collect()`](#collect) — Get cases as a Laravel Collection
- [`getLabel()`](#getlabel) — Get translated label for a case
- [`toSelectList()`](#toselectlist) — Generate key-value pairs for dropdowns
- [`wrap()`](#wrap) — Safely convert raw values to enum instances
- [`is()`](#is) — Check equality with another value
- [`isNot()`](#isnot) — Check inequality with another value
- [`isIn()`](#isin) — Check if value is in a collection
- [`isNotIn()`](#isnotin) — Check if value is not in a collection

---

#### `values()`

Get all enum values as an array:

```php
OrderStatus::values();
// ['pending', 'processing', 'shipped', 'delivered', 'cancelled']
```

#### `names()`

Get all enum case names as an array:

```php
OrderStatus::names();
// ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled']
```

#### `collect()`

Get all enum cases as a Laravel Collection:

```php
OrderStatus::collect();
// Illuminate\Support\Collection containing all OrderStatus cases
```

Use the `#[CollectedBy]` attribute to specify a custom collection class:

```php
<?php

namespace App\Enums;

use App\Collections\StatusCollection;
use TimeZHero\EnhancedEnums\Enums\Attributes\CollectedBy;
use TimeZHero\EnhancedEnums\Enums\Traits\Enhancement;

#[CollectedBy(StatusCollection::class)]
enum OrderStatus: string
{
    use Enhancement;

    case Pending = 'pending';
    case Processing = 'processing';
    // ...
}
```

```php
OrderStatus::collect(); // Returns StatusCollection instance
```

#### `getLabel()`

Get a translated label for the enum case. Supports two translation strategies.

**Key-Based Strategy (Default)**

Translations are looked up at `enums.{snake_case_class}.{value}`:

```php
// In resources/lang/en/enums.php
return [
    'order_status' => [
        'pending' => 'Awaiting Confirmation',
        'processing' => 'Being Processed',
        'shipped' => 'On Its Way',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
    ],
];
```

```php
OrderStatus::Pending->getLabel(); // "Awaiting Confirmation"
```

**JSON Strategy**

Use the `#[TranslationStrategy]` attribute to switch to JSON translations:

```php
<?php

namespace App\Enums;

use TimeZHero\EnhancedEnums\Enums\Attributes\TranslationStrategy;
use TimeZHero\EnhancedEnums\Enums\Traits\Enhancement;

#[TranslationStrategy('json')]
enum PaymentMethod: string
{
    use Enhancement;

    case CreditCard = 'Credit Card';
    case BankTransfer = 'Bank Transfer';
    case PayPal = 'PayPal';
}
```

```php
// In resources/lang/it.json
{
    "Credit Card": "Carta di Credito",
    "Bank Transfer": "Bonifico Bancario"
}
```

```php
PaymentMethod::CreditCard->getLabel(); // "Carta di Credito" (when locale is 'it')
```

#### `toSelectList()`

Generate key-value pairs perfect for HTML dropdowns and form selects:

```php
OrderStatus::toSelectList();
// Collection: ['pending' => 'Pending', 'processing' => 'Processing', ...]
```

#### `wrap()`

Convert raw values to enum instances safely:

```php
OrderStatus::wrap('pending');              // OrderStatus::Pending
OrderStatus::wrap(OrderStatus::Pending);   // OrderStatus::Pending (unchanged)
OrderStatus::wrap('invalid');              // null
OrderStatus::wrap(null);                   // null
```

#### `is()`

Check equality with another enum case or raw value:

```php
$status = OrderStatus::Pending;

$status->is(OrderStatus::Pending);  // true
$status->is('pending');             // true
$status->is(OrderStatus::Shipped);  // false
```

#### `isNot()`

Check inequality with another enum case or raw value:

```php
$status = OrderStatus::Pending;

$status->isNot(OrderStatus::Shipped);  // true
$status->isNot('pending');             // false
```

#### `isIn()`

Check if the value is in a collection of cases or raw values:

```php
$status = OrderStatus::Pending;

$status->isIn([OrderStatus::Pending, OrderStatus::Processing]);  // true
$status->isIn(['shipped', 'delivered']);                         // false
```

#### `isNotIn()`

Check if the value is not in a collection of cases or raw values:

```php
$status = OrderStatus::Pending;

$status->isNotIn(['shipped', 'delivered']);                         // true
$status->isNotIn([OrderStatus::Pending, OrderStatus::Processing]);  // false
```

## Testing

```bash
composer test
```

## Code Style

This package uses [Laravel Pint](https://laravel.com/docs/pint) for code styling.

```bash
# Fix code style
composer lint

# Check code style without fixing
composer lint-check
```

## License

MIT
