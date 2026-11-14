<?php

declare(strict_types=1);

namespace TimeZHero\EnhancedEnums\Tests\Fixtures;

use TimeZHero\EnhancedEnums\Enums\Traits\Enhancement;

enum PureEnum
{
    use Enhancement;

    case Draft;
    case InReview;
}
