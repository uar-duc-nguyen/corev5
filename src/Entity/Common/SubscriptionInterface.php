<?php

namespace EssentialEd\Core\Entity\Common;

use EssentialEd\Core\Entity\Platform\IndieSubscription;

interface SubscriptionInterface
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
     * @return \DateTime|null
     */
    public function getDeletedAt();

    /**
     * @param \DateTime $deletedAt
     * @return self
     */
    public function setDeletedAt(\DateTime $deletedAt);

    /**
     * @return int
     */
    public function getUserId();

    /**
     * @param int $userId
     * @return IndieSubscription
     */
    public function setUserId($userId);

    /**
     * @return string
     */
    public function getGatewayType();

    /**
     * @param string $gatewayType
     * @return IndieSubscription
     */
    public function setGatewayType($gatewayType);

    /**
     * @return string
     */
    public function getGatewaySubscriptionId();

    /**
     * @param string $gatewaySubscriptionId
     * @return IndieSubscription
     */
    public function setGatewaySubscriptionId($gatewaySubscriptionId);

    /**
     * @return string
     */
    public function getPaymentIdentifierType();

    /**
     * @param string $paymentIdentifierType
     * @return IndieSubscription
     */
    public function setPaymentIdentifierType($paymentIdentifierType);

    /**
     * @return string
     */
    public function getPaymentIdentifierValue();

    /**
     * @param string $paymentIdentifierValue
     * @return IndieSubscription
     */
    public function setPaymentIdentifierValue($paymentIdentifierValue);

    /**
     * @return string
     */
    public function getAvaTaxDocumentCode();

    /**
     * @param string $gatewayType
     * @return IndieSubscription
     */
    public function setAvaTaxDocumentCode($avaTaxDocumentCode);

    /**
     * @return float
     */
    public function getEstimatedTax();

    /**
     * @param float $estimatedTax
     * @return IndieSubscription
     */
    public function setEstimatedTax($estimatedTax);

    /**
     * @return \DateTime|null
     */
    public function getCancelledAt();

    /**
     * @param \DateTime|null $cancelledAt
     * @return IndieSubscription
     */
    public function setCancelledAt($cancelledAt);

    public function getPaymentIdentifierTypes();

    public function getGatewayTypes();

    /**
     * @return \DateTime
     */
    public function getCreatedAt();

    /**
     * @param \DateTime $createdAt
     * @return self
     */
    public function setCreatedAt(\DateTime $createdAt);

    /**
     * @return \DateTime
     */
    public function getUpdatedAt();

    /**
     * @param \DateTime $updatedAt
     * @return self
     */
    public function setUpdatedAt(\DateTime $updatedAt);
}
