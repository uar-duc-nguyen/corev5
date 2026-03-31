<?php

namespace EssentialEd\Core\Manager;

use EssentialEd\Core\Doctrine\EntityManager;
use EssentialEd\Core\Entity\Payment\UserSubscriptionInterface;

class FooSubscriptionManager
{
    /**
     * @var EntityManager
     */
    protected $entityManager;

    public function __construct(EntityManager $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    /**
     * Sample method of a service
     *
     * @param UserSubscriptionInterface $userSubscription
     * @return void
     */
    public function createFoo(UserSubscriptionInterface $userSubscription)
    {
        $this->getEntityManager()->persist($userSubscription);
        $this->getEntityManager()->flush();
    }

    /**
     * @return EntityManager
     */
    public function getEntityManager()
    {
        return $this->entityManager;
    }

    /**
     * @param EntityManager $entityManager
     * @return FooSubscriptionManager
     */
    public function setEntityManager($entityManager)
    {
        $this->entityManager = $entityManager;
        return $this;
    }
}
