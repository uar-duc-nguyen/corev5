<?php

namespace EssentialEd\Core\Manager;

use EssentialEd\Core\Entity\Payment\UserSubscriptionInterface;

interface SubscriptionManagerInterface
{
    public function create(array $input);

    public function update(UserSubscriptionInterface $subscription, $context = []);

    public function cancel(UserSubscriptionInterface $userSubscription, $stopSubscription = false, $date = null, $paymentId = null);

    /**
     * @param  \EssentialEd\Core\Entity\Payment\UserSubscriptionInterface  $userSubscription
     * @param \DateTime $expiresAt
     * @param string $paymentIdentifierType
     * @param string $paymentIdentifierValue
     * @param \DateTime|null $servicePeriodStart
     * @return mixed
     */
    public function renew(UserSubscriptionInterface $subscription, $expiresAt, $paymentIdentifierType, $paymentIdentifierValue, $servicePeriodStart = null);
}
