<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface UserEnrollmentHistoryInterface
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
     * @return int
     */
    public function getEnrollmentId();

    /**
     * @param int $enrollmentId
     * @return self
     */
    public function setEnrollmentId($enrollmentId);

    /**
     * @return string
     */
    public function getBundleId();

    /**
     * @param int $bundleId
     * @return self
     */
    public function setBundleId($bundleId);

    /**
     * @return string
     */
    public function getPaymentOption();

    /**
     * @param string $paymentOption
     * @return self
     */
    public function setPaymentOption($paymentOption);

    /**
     * @return int
     */
    public function getVoucherCodeId();

    /**
     * @param int $voucherCodeId
     * @return self
     */
    public function setVoucherCodeId($voucherCodeId);

    /**
     * @return \DateTime|null
     */
    public function getCurrentPeriodStart();

    /**
     * @param \DateTime $currentPeriodStart
     * @return self
     */
    public function setCurrentPeriodStart(\DateTime $currentPeriodStart);

    /**
     * @return \DateTime|null
     */
    public function getCurrentPeriodEnd();

    /**
     * @param \DateTime $currentPeriodEnd
     * @return self
     */
    public function setCurrentPeriodEnd(\DateTime $currentPeriodEnd);

    /**
     * @return \DateTime|null
     */
    public function getCancelledAt();

    /**
     * @param \DateTime $cancelledAt
     * @return self
     */
    public function setCancelledAt(\DateTime $cancelledAt);

    /**
     * @return string
     */
    public function getSource();

    /**
     * @param string $source
     * @return self
     */
    public function setSource($source);

    /**
     * @return \DateTime|null
     */
    public function getDeletedAt();

    /**
     * @param \DateTime $deletedAt
     * @return self
     */
    public function setDeletedAt(\DateTime $deletedAt);
}