<?php

namespace EssentialEd\Core\Doctrine;

use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\Event\PreFlushEventArgs;


class EntitySubscriber implements EventSubscriber
{
    public function getSubscribedEvents()
    {
        return [
            'preFlush'
        ];
    }

    public function preFlush(PreFlushEventArgs $args)
    {
        $entityManager = $args->getEntityManager();
        $entityManager->clear();
        throw new \Exception('This database connection is readonly!');
    }
}