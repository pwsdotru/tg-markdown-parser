<?php

declare(strict_types=1);

namespace unit;

use TgMarkdownParser\Token;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use PHPUnit\Framework\Attributes\DataProvider;

final class TokenTest extends TestCase
{
    public function testContructData1(): void
    {
        $data = ['offset' => 1, 'length' => 10, 'type' => 'bold', 'url' => ''];
        $obj = new Token($data);
        $this->assertEquals(1, $this->getPrivateProperty($obj, '_offset'));
        $this->assertEquals(10, $this->getPrivateProperty($obj, '_length'));
        $this->assertEquals('bold', $this->getPrivateProperty($obj, '_type'));
        $this->assertEquals('', $this->getPrivateProperty($obj, '_url'));
    }

    public function testContructData2(): void
    {
        $data = ['offset' => 1, 'length' => 10, 'type' => 'bold', 'url' => null];
        $obj = new Token($data);
        $this->assertEquals(1, $this->getPrivateProperty($obj, '_offset'));
        $this->assertEquals(10, $this->getPrivateProperty($obj, '_length'));
        $this->assertEquals('bold', $this->getPrivateProperty($obj, '_type'));
        $this->assertEquals(null, $this->getPrivateProperty($obj, '_url'));
    }

    /**
     * @return mixed
     */
    protected function getPrivateProperty(Token $obj, string $propertyName)
    {
        $reflectionClass = new ReflectionClass($obj);
        $property = $reflectionClass->getProperty($propertyName);
        return $property->getValue($obj);
    }
}
