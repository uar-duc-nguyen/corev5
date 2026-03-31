<?php

namespace EssentialEd\Core\Entity\Payment;

interface SubscriptionCancellationInterface
{
    /**
     * @return int
     */
    public function getId();

    /**
     * @param int $id
     * @return self
     */
    public function setId($id);

    /**
     * @return UserSubscriptionInterface|null
     */
    public function getSubscription();

    /**
     * @param UserSubscriptionInterface $subscription
     * @return self
     */
    public function setSubscription(UserSubscriptionInterface $subscription);

    /**
     * @return UserPaymentInterface|null
     */
    public function getPayment();

    /**
     * @param UserPaymentInterface $payment
     * @return self
     */
    public function setPayment(UserPaymentInterface $payment);

    /**
     * @return \DateTime
     */
    public function getCancelledAt();

    /**
     * @param \DateTime $cancelledAt
     * @return self
     */
    public function setCancelledAt(\DateTime $cancelledAt);
}
