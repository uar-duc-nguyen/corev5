<?php

namespace EssentialEd\Core\Entity\Payment;

interface UserEnrollmentInterface
{
    const PURCHASE_TYPE_ONE_TIME = 'one_time';
    const PURCHASE_TYPE_SUBSCRIPTION = 'subscription';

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
    public function getBundleUuid();

    /**
     * @param string $bundleUuid
     * @return self
     */
    public function setBundleUuid($bundleUuid);

    /**
     * @return float
     */
    public function getBasePrice();

    /**
     * @param float $basePrice
     * @return self
     */
    public function setBasePrice($basePrice);

    /**
     * @return float
     */
    public function getDiscountAmount();

    /**
     * @param float $discountAmount
     * @return self
     */
    public function setDiscountAmount($discountAmount);

    /**
     * @return string
     */
    public function getDiscountUuid();

    /**
     * @param string $discountUuid
     * @return self
     */
    public function setDiscountUuid($discountUuid);

    /**
     * @return UserSubscriptionInterface|null
     */
    public function getSubscription();

    /**
     * @param UserSubscriptionInterface|null $subscription
     * @return self
     */
    public function setSubscription($subscription);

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

    /**
     * @return float
     */
    public function getPrice();

    /**
     * @return UserPaymentInterface|null
     */
    public function getLifetimePayment();

    /**
     * @param boolean $isLifetimeAccess
     * @return self
     */
    public function setLifetimeAccess($isLifetimeAccess);

    /**
     * @return bool
     */
    public function isLifetimeAccess();

    /**
     * @param boolean $isTrial
     * @return self
     */
    public function setTrial($isTrial);

    /**
     * @return bool
     */
    public function isTrial();

    /**
     * @return bool
     */
    public function isRecurring();

    /**
     * @param boolean $byAdmin
     * @return self
     */
    public function setCreatedByAdmin($isCreatedByAdmin);

    /**
     * @return bool
     */
    public function isCreatedByAdmin();
}
