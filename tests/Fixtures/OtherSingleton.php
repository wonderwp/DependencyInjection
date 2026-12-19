<?php

declare(strict_types=1);

namespace WonderWp\Component\DependencyInjection\Tests\Fixtures;

use WonderWp\Component\DependencyInjection\SingletonInterface;
use WonderWp\Component\DependencyInjection\SingletonTrait;

class OtherSingleton implements SingletonInterface
{
    use SingletonTrait;
}
