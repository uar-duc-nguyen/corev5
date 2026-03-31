<?php

namespace EssentialEd\Core\Manager;

use EssentialEd\Core\Doctrine\PaymentEntityManagerInterface;
use EssentialEd\Core\Entity\Common\Subscription;
use EssentialEd\Core\Entity\Common\SubscriptionInterface;
use EssentialEd\Core\Entity\Payment\SubscriptionCancellation;
use EssentialEd\Core\Event\SubscriptionCreated as SubscriptionCreatedEvent;
use EssentialEd\Core\Event\SubscriptionUpdated as SubscriptionUpdatedEvent;
use EssentialEd\Core\Event\SubscriptionCanceled as SubscriptionCanceledEvent;
use EssentialEd\Core\Event\SubscriptionRenewed as SubscriptionRenewedEvent;
use EssentialEd\Core\Event\EventDispatcherInterface;

use EssentialEd\Core\Exception\CoreV5Exception;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Manager\Traits\EntityManagerAware;
use EssentialEd\Core\Manager\Traits\EventDispatcherAware;
use EssentialEd\Core\Manager\Traits\LoggerAware;
use EssentialEd\Core\Repository\Platform\UserRepository;
use EssentialEd\Core\Repository\Payment\UserSubscriptionRepository as SubscriptionRepository;
use EssentialEd\Core\Repository\Payment\UserPaymentRepository;
use EssentialEd\Core\Repository\Payment\SubscriptionCancellationRepository;
use EssentialEd\Core\Entity\Payment\UserSubscriptionInterface;
use EssentialEd\Core\Validator\SubscriptionValidator;

/**
 * Class SubscriptionManager
 * @package EssentialEd\Core\Manager
 */
class SubscriptionManager implements SubscriptionManagerInterface
{
    use EntityManagerAware;
    use EventDispatcherAware;
    use LoggerAware;

    /**
     * @var SubscriptionRepository
     */
    protected $subscriptionRepository;

    /**
     * @var UserRepository
     */
    protected $userRepository;

    /**
     * @var SubscriptionValidator
     */
    protected $validator;

    /**
     * @var UserPaymentRepository
     */
    protected $userPaymentRepository;

    /**
     * @var SubscriptionCancellationRepository
     */
    protected $subscriptionCancellationRepository;

    /**
     * SubscriptionManager constructor.
     * @param SubscriptionRepository $subscriptionRepository
     * @param UserPaymentRepository $userPaymentRepository
     * @param SubscriptionValidator $validator
     * @param SubscriptionCancellationRepository $subscriptionCancellationRepository
     * @param UserRepository $userRepository
     * @param PaymentEntityManagerInterface $entityManager
     * @param LoggerInterface $logger
     */
    public function __construct(
        SubscriptionRepository $subscriptionRepository,
        UserPaymentRepository $userPaymentRepository,
        SubscriptionValidator $validator,
        SubscriptionCancellationRepository $subscriptionCancellationRepository,
        UserRepository $userRepository,
        PaymentEntityManagerInterface $entityManager,
        EventDispatcherInterface $eventDispatcher,
        LoggerInterface $logger
    ) {
        $this->userRepository = $userRepository;
        $this->subscriptionRepository = $subscriptionRepository;
        $this->validator = $validator;
        $this->userPaymentRepository = $userPaymentRepository;
        $this->subscriptionCancellationRepository = $subscriptionCancellationRepository;
        $this->entityManager = $entityManager;
        $this->eventDispatcher = $eventDispatcher;
        $this->logger = $logger;
    }

    public function create(array $input)
    {
        $this->getEntityManager()->beginTransaction();

        $subscription = null;

        try {
            $subscription = $this->getSubscriptionRepository()->create($input);

            if (!$this->getValidator()->validate($subscription)) {
                $this->getLogger()->error('Invalid subscription data', [
                    'input' => $input,
                ]);
                throw new \Exception('Input data is not valid');
            }

            $this->getEntityManager()->persistAndFlush($subscription);

            $this->getEntityManager()->commit();
        } catch (\Exception $e) {
            $this->getEntityManager()->rollBack();
            $this->getLogger()->error('Subscription creation failed', (array)$subscription);
            throw $e;
        }

        $this->getEventDispatcher()->dispatch(new SubscriptionCreatedEvent($subscription));

        $this->getLogger()->info('Subscription created', (array)$subscription);

        return $subscription;
    }

    /**
     * @param  UserSubscriptionInterface  $userSubscription
     * @param boolean $stopSubscription
     * @param \DateTime | null $date
     * @param int | null $paymentId
     * @return void
     * @throws CoreV5Exception
     */
    public function cancel(UserSubscriptionInterface $userSubscription, $stopSubscription = false, $date = null, $paymentId = null)
    {
        if (!empty($userSubscription->getCancelledAt())) {
            throw new CoreV5Exception('Cant cancel a cancelled subscription');
        }

        $now = $date ?: new \DateTime();

        $userSubscription->setCancelledAt($now);
        $userSubscription->setGracePeriod(false);

        if ($stopSubscription) {
            $userSubscription->setExpiresAt($now);
        }

        if(!is_null($paymentId)) {
            $userPayment = $this->getUserPaymentRepository()->find($paymentId);
        } else {
            $userPayment = $this->getUserPaymentRepository()->findOneBy(
                ['subscription' => $userSubscription],
                ['createdAt' => 'DESC']
            );
        }

        if ($userPayment) {
            $subscriptionCancellation = (new SubscriptionCancellation())
                ->setPayment($userPayment)
                ->setSubscription($userSubscription)
                ->setCancelledAt($now)
            ;
            $this->getEntityManager()->persist($subscriptionCancellation);
        }

        $this->getEntityManager()->persist($userSubscription);

        $this->getEntityManager()->flush();

        $this->getEventDispatcher()->dispatch(new SubscriptionCanceledEvent($userSubscription));

        $this->getLogger()->info('Subscription cancelled', (array)$userSubscription);
    }

    /**
     * @param UserSubscriptionInterface $subscription
     * @return bool
     */
    public function shouldCreateNew(UserSubscriptionInterface $subscription)
    {
        return empty($subscription->getGatewaySubscriptionId()) || $subscription->getGatewayType() != Subscription::PAYMENT_GATEWAY_STRIPE
            || (!$subscription->isActive() && !$subscription->getGracePeriod());
    }

    /**
     * @param  \EssentialEd\Core\Entity\Payment\UserSubscriptionInterface  $subscription
     * @param \DateTime $expiresAt
     * @param string $paymentIdentifierType
     * @param string $paymentIdentifierValue
     * @param \DateTime|null $servicePeriodStart
     * @return \EssentialEd\Core\Entity\Payment\UserSubscriptionInterface
     */
    public function renew(UserSubscriptionInterface $subscription, $expiresAt, $paymentIdentifierType, $paymentIdentifierValue, $servicePeriodStart = null, $avaTaxDocumentCode = null)
    {
        if (is_null($servicePeriodStart)) {
            $servicePeriodStart = new \DateTime();
        }

        $subscription->setServicePeriodStart($servicePeriodStart);
        $subscription->setPaymentIdentifierType($paymentIdentifierType);
        $subscription->setPaymentIdentifierValue($paymentIdentifierValue);
        $subscription->setExpiresAt($expiresAt);
        $subscription->setPaymentFailedAt(null);
        $subscription->setCancelledAt(null);
        $subscription->setGracePeriod(false);

        if ($avaTaxDocumentCode) {
            $subscription->setAvaTaxDocumentCode($avaTaxDocumentCode);
        }

        $subscription = $this->update($subscription, ['action' => 'renewed']);

        $this->getEventDispatcher()->dispatch(new SubscriptionRenewedEvent($subscription));

        return $subscription;
    }

    public function update(UserSubscriptionInterface $subscription, $context = [])
    {
        $this->getEntityManager()->persist($subscription);
        $this->getEntityManager()->flush();

        $this->getEventDispatcher()->dispatch(new SubscriptionUpdatedEvent($subscription, $context));

        $this->getLogger()->info('Subscription ' . (isset($context['action']) ? $context['action'] : 'updated'), (array)$subscription);

        return $subscription;
    }

    public function updatePaymentIdentifier($id, $type, $value)
    {
        if ($userSubscription = $this->getSubscriptionRepository()->find($id)) {
            $subscriptionValidator = new SubscriptionValidator($this->userRepository);

            $userSubscription->setPaymentIdentifierType($type);
            $userSubscription->setPaymentIdentifierValue($value);

            if ($subscriptionValidator->validatePaymentIdentifier($userSubscription)) {
                $this->getEntityManager()->persistAndFlush($userSubscription);
            } else {
                throw new \Exception('Payment identifier is not valid');
            }
        } else {
            throw new \Exception('UserSubscription not found: ID#' . $id);
        }
    }

    public function updateEstimatedTax($id, $estimatedTax)
    {
        if ($userSubscription = $this->getSubscriptionRepository()->find($id)) {
            $userSubscription->setEstimatedTax($estimatedTax);

            $this->getEntityManager()->flush();
        } else {
            throw new \Exception('UserSubscription not found: ID#' . $id);
        }
    }

    /**
     * @return SubscriptionValidator
     */
    public function getValidator()
    {
        return $this->validator;
    }

    /**
     * @param SubscriptionValidator $validator
     * @return SubscriptionManager
     */
    protected function setValidator($validator)
    {
        $this->validator = $validator;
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
     * @return SubscriptionRepository
     */
    public function getSubscriptionRepository()
    {
        return $this->subscriptionRepository;
    }

    /**
     * @return SubscriptionCancellationRepository
     */
    public function getSubscriptionCancellationRepository()
    {
        return $this->subscriptionCancellationRepository;
    }

    /**
     * @return UserPaymentRepository
     */
    public function getUserPaymentRepository()
    {
        return $this->userPaymentRepository;
    }
}
