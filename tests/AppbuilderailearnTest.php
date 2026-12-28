<?php
/**
 * Tests for AppBuilderAILearn
 */

use PHPUnit\Framework\TestCase;
use Appbuilderailearn\Appbuilderailearn;

class AppbuilderailearnTest extends TestCase {
    private Appbuilderailearn $instance;

    protected function setUp(): void {
        $this->instance = new Appbuilderailearn(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Appbuilderailearn::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
