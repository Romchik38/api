<?php

declare(strict_types=1);

namespace Romchik38\Api;

use InvalidArgumentException;

final class ErrorDto extends AbstractDto
{
    /** @throws InvalidArgumentException On blank message. */
    public function __construct(
        public readonly string $errorMessage
    ) {
        if ($errorMessage === '') {
            throw new InvalidArgumentException('param error message is invalid');
        }
    }

    public function jsonSerialize(): mixed
    {
        return [
            $this::STATUS_FIELD => $this::ERROR_FIELD,
            $this::RESULT_FIELD => $this->errorMessage,
        ];
    }
}
