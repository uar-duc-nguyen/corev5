<?php

namespace EssentialEd\Core\Entity\Payment;

interface UserPaymentInterface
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
     * @return int
     */
    public function getUserId();

    /**
     * @param int $userId
     * @return self
     */
    public function setUserId($userId);

    /**
     * @return string
     */
    public function getStatus();

    /**
     * @param string $status
     * @return self
     */
    public function setStatus($status);

    /**
     * @return string
     */
    public function getGatewayType();

    /**
     * @param string $gatewayType
     * @return self
     */
    public function setGatewayType($gatewayType);

    /**
     * @return string
     */
    public function getGatewayTransactionId();

    /**
     * @param string $gatewayTransactionId
     * @return self
     */
    public function setGatewayTransactionId($gatewayTransactionId);

    /**
     * @return string
     */
    public function getGatewaySubscriptionId();

    /**
     * @param string $gatewayTransactionId
     * @return self
     */
    public function setGatewaySubscriptionId($gatewayTransactionId);

    /**
     * @return float
     */
    public function getTaxAmount();

    /**
     * @param float $taxAmount
     * @return self
     */
    public function setTaxAmount($taxAmount);

    /**
     * @return string
     */
    public function getBillingZipCode();

    /**
     * @param string $billingZipCode
     * @return self
     */
    public function setBillingZipCode($billingZipCode);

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
     * @return UserEnrollmentInterface|null
     */
    public function getEnrollment();

    /**
     * @param UserEnrollmentInterface $enrollment
     * @return self
     */
    public function setEnrollment(UserEnrollmentInterface $enrollment);

    /**
     * @return \DateTime
     */
    public function getCreatedAt();

    /**
     * @param \DateTime $paidAt
     * @return self
     */
    public function setCreatedAt(\DateTime $paidAt);

    /**
     * @return \DateTime
     */
    public function getPaidAt();

    /**
     * @param \DateTime $paidAt
     * @return self
     */
    public function setPaidAt(\DateTime $paidAt);

    /**
     * @return \DateTime
     */
    public function getFailedAt();

    /**
     * @param \DateTime $failedAt
     * @return self
     */
    public function setFailedAt(\DateTime $failedAt);

    /**
     * @return \DateTime|null
     */
    public function getServicePeriodStart();

    /**
     * @param \DateTime $servicePeriodStart
     * @return self
     */
    public function setServicePeriodStart(\DateTime $servicePeriodStart);

    /**
     * @return \DateTime|null
     */
    public function getServicePeriodEnd();

    /**
     * @param \DateTime $servicePeriodEnd
     * @return self
     */
    public function setServicePeriodEnd(\DateTime $servicePeriodEnd);

    /**
     * @return float
     */
    public function getSubtotal();

    /**
     * @return float
     */
    public function getPrice();

    /**
     * @return float
     */
    public function getTotal();

    /**
     * @param float $subtotal
     * @return self
     */
    public function setSubtotal($subtotal);

    /**
     * @return string
     */
    public function getPaymentIdentifierType();

    /**
     * @param string $paymentIdentifierType
     * @return self
     */
    public function setPaymentIdentifierType($paymentIdentifierType);

    /**
     * @return string
     */
    public function getPaymentIdentifierValue();

    /**
     * @param string $paymentIdentifierValue
     * @return self
     */
    public function setPaymentIdentifierValue($paymentIdentifierValue);

    /**
     * @return string
     */
    public function getAvaTaxDocumentCode();

    /**
     * @param $avaTaxDocumentCode
     * @return self
     */
    public function setAvaTaxDocumentCode($avaTaxDocumentCode);

    /**
     * @return boolean
     */
    public function isRenewed();

    /**
     * @param boolean $renewed
     * @return self
     */
    public function setRenewed($renewed);

    /**
     * @return boolean
     */
    public function isPending();

    /**
     * @return boolean
     */
    public function isPaid();

    /**
     * @return boolean
     */
    public function isFailed();

}
