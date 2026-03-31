<?php

namespace EssentialEd\Core\Manager;

use Doctrine\ORM\EntityManagerInterface;
use EssentialEd\Core\Entity\Payment\UserEnrollmentInterface;
use EssentialEd\Core\Repository\Payment\UserEnrollmentRepository;
use EssentialEd\Core\Repository\Platform\UserRepository;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Event\EventDispatcherInterface;

interface EnrollmentManagerInterface
{
    /**
     * @param array $input
     * @return self
     */
    public function create(array $input);

    /**
     * @param UserEnrollmentInterface $enrollment
     * @return UserEnrollmentInterface
     */
    public function cancel(UserEnrollmentInterface $enrollment);

    /**
     * @return UserEnrollmentRepository
     */
    public function getEnrollmentRepository();

    /**
     * @param mixed $enrollmentRepository
     * @return self
     */
    public function setEnrollmentRepository($enrollmentRepository);

    /**
     * @return UserRepository
     */
    public function getUserRepository();

    /**
     * @param UserRepository $userRepository
     * @return self
     */
    public function setUserRepository(UserRepository $userRepository);

    /**
     * @return SubscriptionManagerInterface
     */
    public function getSubscriptionManager();

    /**
     * @param SubscriptionManagerInterface $subscriptionManager
     * @return self
     */
    public function setSubscriptionManager($subscriptionManager);

    /**
     * @return EntityManagerInterface
     */
    public function getEntityManager();

    /**
     * @param EntityManagerInterface $entityManager
     * @return self
     */
    public function setEntityManager(EntityManagerInterface $entityManager);

    /**
     * @return EventDispatcherInterface
     */
    public function getEventDispatcher();

    /**
     * @param EventDispatcherInterface $eventDispatcher
     * @return self
     */
    public function setEventDispatcher(EventDispatcherInterface $eventDispatcher);

    /**
     * @return LoggerInterface
     */
    public function getLogger();

    /**
     * @param LoggerInterface $logger
     * @return self
     */
    public function setLogger(LoggerInterface $logger);
}
