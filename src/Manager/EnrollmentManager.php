<?php

namespace EssentialEd\Core\Manager;

use EssentialEd\Core\Doctrine\PaymentEntityManagerInterface;
use EssentialEd\Core\Entity\Payment\UserEnrollmentInterface;
use EssentialEd\Core\Entity\Payment\UserPaymentInterface;
use EssentialEd\Core\Entity\Payment\UserSubscriptionInterface;
use EssentialEd\Core\Event\EnrollmentCreated as EnrollmentCreatedEvent;
use EssentialEd\Core\Event\EnrollmentCanceled as EnrollmentCanceledEvent;
use EssentialEd\Core\Exception\CoreV5Exception;
use EssentialEd\Core\Manager\Traits\EntityManagerAware;
use EssentialEd\Core\Manager\Traits\EventDispatcherAware;
use EssentialEd\Core\Manager\Traits\LoggerAware;
use EssentialEd\Core\Repository\Payment\UserEnrollmentRepository;
use EssentialEd\Core\Repository\Payment\UserPaymentRepository;
use EssentialEd\Core\Repository\Payment\UserSubscriptionRepository;
use EssentialEd\Core\Repository\Platform\UserRepository;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Event\EventDispatcherInterface;

/**
 * Class EnrollmentManager
 * @package EssentialEd\Core\Manager
 */
class EnrollmentManager implements EnrollmentManagerInterface
{
    use EntityManagerAware;
    use EventDispatcherAware;
    use LoggerAware;

    /**
     * @var SubscriptionManagerInterface
     */
    protected $subscriptionManager;

    /**
     * @var UserRepository
     */
    protected $userRepository;

    /**
     * @var UserEnrollmentRepository
     */
    protected $enrollmentRepository;

    /**
     * @var UserPaymentRepository
     */
    protected $paymentRepository;

    /**
     * @var UserSubscriptionRepository
     */
    protected $subscriptionRepository;

    /**
     * EnrollmentManager constructor.
     * @param SubscriptionManager $subscriptionManager
     * @param UserEnrollmentRepository $enrollmentRepository
     * @param UserRepository $userRepository
     * @param UserPaymentRepository $paymentRepository
     * @param UserSubscriptionRepository $subscriptionRepository
     * @param PaymentEntityManagerInterface $entityManager
     * @param EventDispatcherInterface $eventDispatcher
     * @param LoggerInterface $logger
     */
    public function __construct(
        SubscriptionManager $subscriptionManager,
        UserEnrollmentRepository $enrollmentRepository,
        UserRepository $userRepository,
        UserPaymentRepository $paymentRepository,
        UserSubscriptionRepository $subscriptionRepository,
        PaymentEntityManagerInterface $entityManager,
        EventDispatcherInterface $eventDispatcher,
        LoggerInterface $logger
    ) {
        $this->subscriptionManager = $subscriptionManager;
        $this->userRepository = $userRepository;
        $this->enrollmentRepository = $enrollmentRepository;
        $this->paymentRepository = $paymentRepository;
        $this->subscriptionRepository = $subscriptionRepository;
        $this->entityManager = $entityManager;
        $this->logger = $logger;
        $this->eventDispatcher = $eventDispatcher;
    }

    /**
     * @param array $input
     * @return UserEnrollmentInterface
     * @throws CoreV5Exception
     * @throws \Doctrine\DBAL\ConnectionException
     */
    public function create(array $input)
    {
        $this->getEntityManager()->beginTransaction();

        try {
            $enrollment = $this->getEnrollmentRepository()->create($input);

            if (!$this->enableBundle($enrollment)) {
                throw new CoreV5Exception('Unable to create enrollment because bundle cant be enabled');
            }

            $this->getEntityManager()->persistAndFlush($enrollment);

            $this->getEntityManager()->commit();
        } catch (\Exception $e) {
            $this->getEntityManager()->rollBack();
            $this->getLogger()->error('Enrollment creation failed', $input);
            throw $e;
        }

        $this->getEventDispatcher()->dispatch(new EnrollmentCreatedEvent($enrollment));

        $this->getLogger()->info('Enrollment created', (array)$enrollment);

        return $enrollment;
    }

    /**
     * @param UserEnrollmentInterface $enrollment
     * @return UserEnrollmentInterface
     */
    public function cancel(UserEnrollmentInterface $enrollment)
    {
        $enrollment->setDeletedAt(new \DateTime());

        $this->getEntityManager()->persist($enrollment);
        $this->getEntityManager()->flush($enrollment);

        $this->getEventDispatcher()->dispatch(new EnrollmentCanceledEvent($enrollment));

        $this->getLogger()->info('Enrollment canceled', (array)$enrollment);

        return $enrollment;
    }

    /**
     * @param UserEnrollmentInterface $enrollment
     * @param string $accessType
     * @param string $accessIdentifier
     * @return UserEnrollmentInterface
     * @throws CoreV5Exception
     */
    public function updateAccessType(UserEnrollmentInterface $enrollment, $accessType, $accessIdentifier)
    {
        if ($accessType == UserEnrollmentInterface::PURCHASE_TYPE_SUBSCRIPTION && $enrollment->isLifetimeAccess()) {
            throw new CoreV5Exception('Cannot convert from lifetime to subscription');
        }

        if ($accessType == UserEnrollmentInterface::PURCHASE_TYPE_ONE_TIME) {
            $payment = $this->getPaymentRepository()->find($accessIdentifier);

            if (!$payment instanceof UserPaymentInterface) {
                throw new CoreV5Exception('Payment not found');
            }

            $enrollment->setLifetimeAccess(true);
            $enrollment->setSubscription(null);

            $this->getEntityManager()->persist($enrollment);
        }

        if ($accessType == UserEnrollmentInterface::PURCHASE_TYPE_SUBSCRIPTION) {
            $subscription = $this->getSubscriptionRepository()->find($accessIdentifier);

            if (!$subscription instanceof UserSubscriptionInterface) {
                throw new CoreV5Exception('Subscription not found');
            }
            $enrollment->setSubscription($subscription);

            $this->getEntityManager()->persist($enrollment);
        }

        $this->getEntityManager()->flush();

        return $enrollment;
    }

    /**
     * THIS METHOD IS FOR DEMONSTRATION PURPOSES ONLY, LOGIC WILL BE IMPLEMENTED WITH
     * https://secure.upandrunningsoftware.com/jira/browse/EEC-6207
     *
     * @todo: implement this
     * @param UserEnrollmentInterface $enrollment
     * @return bool
     */
    public function enableBundle(UserEnrollmentInterface $enrollment)
    {
        return true;
    }


    /**
     * @return UserEnrollmentRepository
     */
    public function getEnrollmentRepository()
    {
        return $this->enrollmentRepository;
    }

    /**
     * @param mixed $enrollmentRepository
     * @return EnrollmentManagerInterface
     */
    public function setEnrollmentRepository($enrollmentRepository)
    {
        $this->enrollmentRepository = $enrollmentRepository;
        return $this;
    }

    /**
     * @return UserRepository
     */
    public function getUserRepository()
    {
        return $this->userRepository;
    }

    /**
     * @param UserRepository $userRepository
     * @return EnrollmentManagerInterface
     */
    public function setUserRepository(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
        return $this;
    }

    /**
     * @return SubscriptionManagerInterface
     */
    public function getSubscriptionManager()
    {
        return $this->subscriptionManager;
    }

    /**
     * @param SubscriptionManagerInterface $subscriptionManager
     * @return EnrollmentManagerInterface
     */
    public function setSubscriptionManager($subscriptionManager)
    {
        $this->subscriptionManager = $subscriptionManager;
        return $this;
    }

    /**
     * @return UserPaymentRepository
     */
    public function getPaymentRepository()
    {
        return $this->paymentRepository;
    }

    /**
     * @param UserPaymentRepository $paymentRepository
     * @return EnrollmentManager
     */
    public function setPaymentRepository($paymentRepository)
    {
        $this->paymentRepository = $paymentRepository;
        return $this;
    }

    /**
     * @return UserSubscriptionRepository
     */
    public function getSubscriptionRepository()
    {
        return $this->subscriptionRepository;
    }

    /**
     * @param UserSubscriptionRepository $subscriptionRepository
     * @return EnrollmentManager
     */
    public function setSubscriptionRepository($subscriptionRepository)
    {
        $this->subscriptionRepository = $subscriptionRepository;
        return $this;
    }
}
