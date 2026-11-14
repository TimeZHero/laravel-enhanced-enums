<?php

declare(strict_types=1);

namespace TimeZHero\EnhancedEnums\Enums;

enum Translation
{
    /** Looks up enums.{snake_case_enum}.{value} in the PHP translation files. */
    case Keys;

    /** Passes the value itself to __(), for JSON translation files. */
    case Json;
}
