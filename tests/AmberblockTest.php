<?php
/**
 * Tests for amberblock
 */

use PHPUnit\Framework\TestCase;
use Amberblock\Amberblock;

class AmberblockTest extends TestCase {
    private Amberblock $instance;

    protected function setUp(): void {
        $this->instance = new Amberblock(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Amberblock::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
