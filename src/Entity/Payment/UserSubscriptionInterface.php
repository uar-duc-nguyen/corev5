<?php

namespace EssentialEd\Core\Entity\Payment;

use EssentialEd\Core\Entity\Common\SubscriptionInterface;

interface UserSubscriptionInterface extends SubscriptionInterface
{
    public function getCancellations();
    public function getEnrollment();

    /**
     * @return \DateTime
     */
    public function getServicePeriodStart();

    /**
     * @param \DateTime | null $servicePeriodStart
     * @return self
     */
    public function setServicePeriodStart($servicePeriodStart);

    public function getExpiresAt();
    public function setExpiresAt($expiresAt);
    public function getPaymentFailedAt();
    public function setPaymentFailedAt($expiresAt);

    /**
     * @return \Doctrine\Common\Collections\Collection | \EssentialEd\Core\Entity\Payment\UserPaymentInterface[]
     */
    public function getPayments();

    /**
     * @param \Doctrine\Common\Collections\Collection | \EssentialEd\Core\Entity\Payment\UserPaymentInterface[] $payments
     * @return self
     */
    public function setPayments($payments);

    /**
     * @return \EssentialEd\Core\Entity\Payment\UserPaymentInterface
     */
    public function getLastPayment();

    /**
     * @return bool
     */
    public function getGracePeriod();

    /**
     * @param boolean $gracePeriod
     * @return self
     */
    public function setGracePeriod($gracePeriod);
}
