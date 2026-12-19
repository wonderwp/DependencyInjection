<?php

namespace WonderWp\Component\DependencyInjection;

use Pimple\Container as PimpleContainer;

class Container extends PimpleContainer implements SingletonInterface
{
    use SingletonTrait {
        SingletonTrait::buildInstance as createInstance;
    }

    /** @inheritdoc */
    public static function buildInstance()
    {
        $instance = static::createInstance();

        return $instance;
    }
}
