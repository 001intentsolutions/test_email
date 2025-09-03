<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;

class SimpleTest extends TestCase
{
    public function testBasicFunctionality(): void
    {
        $this->assertTrue(true);
        $this->assertEquals(2, 1 + 1);
        $this->assertIsString('Hello World');
    }

    public function testArrayOperations(): void
    {
        $array = [1, 2, 3, 4, 5];
        $this->assertCount(5, $array);
        $this->assertContains(3, $array);
        $this->assertEquals(15, array_sum($array));
    }

    public function testStringOperations(): void
    {
        $string = 'Hello World';
        $this->assertEquals('Hello', substr($string, 0, 5));
        $this->assertEquals('WORLD', strtoupper(substr($string, 6)));
        $this->assertEquals(11, strlen($string));
    }
}
