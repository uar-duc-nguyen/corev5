<?php

namespace EssentialEd\Core\Event;

/**
 * Defines a dispatcher for events.
 */
interface EventDispatcherInterface
{
    public function dispatch($event);
}
