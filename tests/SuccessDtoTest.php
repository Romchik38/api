<?php

declare(strict_types=1);

namespace Romchik38\Api\Tests;

use JsonSerializable;
use PHPUnit\Framework\TestCase;
use Romchik38\Api\SuccessDto;

class SuccessDtoTest extends TestCase
{
    private JsonSerializable $data;

    protected function setUp(): void
    {
        $this->data = new class implements JsonSerializable {
            public function jsonSerialize(): mixed
            {
                return ['id' => 1, 'name' => 'test'];
            }
        };
    }

    public function testJsonSerializeReturnsSuccessStructure(): void
    {
        $dto = new SuccessDto($this->data);

        $result = $dto->jsonSerialize();

        $this->assertSame([
            'status' => 'success',
            'result' => $this->data,
        ], $result);
    }

    public function testJsonEncodeReturnsValidJson(): void
    {
        $dto = new SuccessDto($this->data);

        $result = json_encode($dto);

        $this->assertSame('{"status":"success","result":{"id":1,"name":"test"}}', $result);
    }
}
