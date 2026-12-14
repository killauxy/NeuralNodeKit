<?php
/**
 * Tests for NeuralNodeKit
 */

use PHPUnit\Framework\TestCase;
use Neuralnodekit\Neuralnodekit;

class NeuralnodekitTest extends TestCase {
    private Neuralnodekit $instance;

    protected function setUp(): void {
        $this->instance = new Neuralnodekit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Neuralnodekit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
