<?php

declare(strict_types=1);

namespace Romchik38\Api;

use JsonSerializable;

final class SuccessDto extends AbstractDto
{
    public function __construct(
        public readonly JsonSerializable $data,
    ) {
    }

    public function jsonSerialize(): mixed
    {
        return [
            $this::STATUS_FIELD => $this::SUCCESS_FIELD,
            $this::RESULT_FIELD => $this->data,
        ];
    }
}
