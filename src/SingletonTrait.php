<?php

namespace WonderWp\Component\DependencyInjection;

trait SingletonTrait
{
    /** @var SingletonTrait */
    private static $singletonInstance;

    /**
     * @return static
     */
    public static function getInstance()
    {
        if (static::$singletonInstance === null) {
            static::$singletonInstance = static::buildInstance();
        }

        return static::$singletonInstance;
    }

    /**
     * Replaces the shared instance. It must be an instance of the class that uses this trait
     * (or of a subclass): `static`, not `self`, so that each class using the trait (Container,
     * the framework Loader, Request…) checks against itself, not against the first user of the trait.
     *
     * @param SingletonInterface $instance
     *
     * @return void
     *
     * @throws \InvalidArgumentException When $instance is another kind of singleton.
     */
    public static function setInstance(SingletonInterface $instance)
    {
        if (!$instance instanceof static) {
            throw new \InvalidArgumentException(sprintf(
                '%s::setInstance() expects an instance of %s, %s given.',
                static::class,
                static::class,
                get_class($instance)
            ));
        }

        static::$singletonInstance = $instance;
    }

    /**
     * @return static
     */
    public static function buildInstance()
    {
        return new static();
    }
}
