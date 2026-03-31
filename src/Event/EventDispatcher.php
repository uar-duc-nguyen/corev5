<?php

namespace EssentialEd\Core\Event;

/**
 * Decorated event dispatcher
 *
 * @package EssentialEd\Core\Event
 */
class EventDispatcher implements EventDispatcherInterface
{
    protected $dispatcher;

    public function __construct($dispatcher)
    {
        $this->dispatcher = $dispatcher;
    }

    public function dispatch($event)
    {
        if (method_exists($this->getDispatcher(), 'dispatch')) {
            $this->getDispatcher()->dispatch($event);
        } elseif (method_exists($this->getDispatcher(), 'fire')) { // Laravel 4
            $this->getDispatcher()->fire(get_class($event), (array)$event);
        }
    }

    public function getDispatcher()
    {
        return $this->dispatcher;
    }

    public function setDispatcher($dispatcher)
    {
        $this->dispatcher = $dispatcher;
        return $this;
    }
}
