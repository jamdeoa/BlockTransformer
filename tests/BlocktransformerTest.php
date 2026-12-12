<?php
/**
 * Tests for BlockTransformer
 */

use PHPUnit\Framework\TestCase;
use Blocktransformer\Blocktransformer;

class BlocktransformerTest extends TestCase {
    private Blocktransformer $instance;

    protected function setUp(): void {
        $this->instance = new Blocktransformer(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Blocktransformer::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
