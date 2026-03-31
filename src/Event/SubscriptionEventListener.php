<?php

namespace EssentialEd\Core\Event;

use EssentialEd\Core\Doctrine\PaymentEntityManagerInterface;
use EssentialEd\Core\Entity\Payment\UserSubscriptionInterface;
use EssentialEd\Core\Event\EnrollmentUpdated as EnrollmentUpdatedEvent;

/**
 * Class EnrollmentEventListener
 * @package EssentialEd\Core\EventListener
 */
class SubscriptionEventListener
{
    /**
     * @var PaymentEntityManagerInterface
     */
    protected $em;

    /**
     * @var EventDispatcherInterface
     */
    protected $eventDispatcher;

    /**
     * EnrollmentEventListener constructor.
     * @param PaymentEntityManagerInterface $em
     * @param EventDispatcherInterface $eventDispatcher
     */
    public function __construct(
        PaymentEntityManagerInterface $em,
        EventDispatcherInterface $eventDispatcher
    )
    {
        $this->em = $em;
        $this->eventDispatcher = $eventDispatcher;
    }

    public function onUpdated(UserSubscriptionInterface $subscription, $context = [])
    {
        $this->eventDispatcher->dispatch(new EnrollmentUpdatedEvent($subscription->getEnrollment(), $context));

        $isPaymentDetailsUpdate = isset($context['is_payment_details_update'])
            ? $context['is_payment_details_update']
            : false;

        if ($isPaymentDetailsUpdate) {
            $this->eventDispatcher->dispatch(new SubscriptionPaymentDetailsUpdated($subscription, $context));
        }
    }
}
