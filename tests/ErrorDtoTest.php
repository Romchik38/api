<?php

declare(strict_types=1);

namespace Romchik38\Api\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Romchik38\Api\ErrorDto;

class ErrorDtoTest extends TestCase
{
    public function testThrowsOnEmptyMessage(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new ErrorDto('');
    }

    public function testJsonSerializeReturnsErrorStructure(): void
    {
        $dto = new ErrorDto('something went wrong');

        $result = $dto->jsonSerialize();

        $this->assertSame([
            'status' => 'error',
            'result' => 'something went wrong',
        ], $result);
    }

    public function testJsonEncodeReturnsValidJson(): void
    {
        $dto = new ErrorDto('something went wrong');

        $result = json_encode($dto);

        $this->assertSame('{"status":"error","result":"something went wrong"}', $result);
    }
}
