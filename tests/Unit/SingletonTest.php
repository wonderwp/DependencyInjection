<?php

declare(strict_types=1);

namespace WonderWp\Component\DependencyInjection\Tests\Unit;

use PHPUnit\Framework\TestCase;
use WonderWp\Component\DependencyInjection\Container;
use WonderWp\Component\DependencyInjection\Tests\Fixtures\OtherSingleton;

class SingletonTest extends TestCase
{
    private $originalContainer;

    protected function setUp(): void
    {
        $this->originalContainer = Container::getInstance();
    }

    protected function tearDown(): void
    {
        Container::setInstance($this->originalContainer);
    }

    public function testSetInstanceRejectsAnotherSingletonType(): void
    {
        $other = OtherSingleton::getInstance();

        $this->expectException(\InvalidArgumentException::class);

        try {
            Container::setInstance($other);
        } finally {
            $this->assertSame($this->originalContainer, Container::getInstance());
        }
    }

    public function testSetInstanceAcceptsAContainer(): void
    {
        $c = new Container();

        Container::setInstance($c);

        $this->assertSame($c, Container::getInstance());
    }
}
