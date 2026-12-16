<?php

namespace PHPNomad\Core\Tests\Unit\Bootstrap;

use PHPNomad\Core\Bootstrap\CoreInitializer;
use PHPNomad\Core\Tests\TestCase;
use PHPNomad\Di\Container\Container;
use PHPNomad\Di\Interfaces\InstanceProvider;
use PHPNomad\Di\Interfaces\Resetter;

class CoreInitializerResetterTest extends TestCase
{
    public function testResetterResolvesToTheContainer(): void
    {
        $container = new Container();
        $initializer = new CoreInitializer();
        $initializer->setContainer($container);
        $initializer->load();

        $this->assertSame($container, $container->get(Resetter::class));
    }

    public function testInstanceProviderBindingIsUnchanged(): void
    {
        $container = new Container();
        $initializer = new CoreInitializer();
        $initializer->setContainer($container);
        $initializer->load();

        $this->assertNotSame($container, $container->get(InstanceProvider::class));
    }
}
