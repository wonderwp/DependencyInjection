<?php

namespace WonderWp\Component\DependencyInjection;

trait ContainerAwareTrait
{
    /** @var \Pimple\Container */
    protected $container;

    /**
     * @param \Pimple\Container $container
     *
     * @return $this
     */
    public function setContainer(\Pimple\Container $container)
    {
        $this->container = $container;

        return $this;
    }

    /**
     * @return \Pimple\Container
     */
    public function getContainer()
    {
        return $this->container;
    }
}
