<?php

namespace EssentialEd\Core\Event;

use EssentialEd\Core\Entity\Payment\UserSubscriptionInterface;

class SubscriptionPaymentDetailsUpdated
{
    /**
     * @var UserSubscriptionInterface
     */
    public $subscription;

    /**
     * @var array
     */
    public $context = [];

    public function __construct(UserSubscriptionInterface $subscription, array $context = [])
    {
        $this->subscription = $subscription;
        $this->context = $context;
    }
}
