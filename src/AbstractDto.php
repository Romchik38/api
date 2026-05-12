<?php

declare(strict_types=1);

namespace Romchik38\Api;

use JsonSerializable;

abstract class AbstractDto implements JsonSerializable
{
    public const STATUS_FIELD = 'status';

    public const SUCCESS_FIELD = 'success';

    public const ERROR_FIELD = 'error';

    public const RESULT_FIELD = 'result';
}
