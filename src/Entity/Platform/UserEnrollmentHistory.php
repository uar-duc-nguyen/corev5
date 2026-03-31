<?php

namespace EssentialEd\Core\Entity\Platform;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\UserEnrollmentHistoryInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\Softdeleteable;
use EssentialEd\Core\Entity\Traits\Timestampable;
use EssentialEd\Core\Repository\Platform\UserEnrollmentHistoryRepository;
use Gedmo\Mapping\Annotation as Gedmo;

/**
 * @ORM\Table("user_enrollment_history")
 * @ORM\Entity(repositoryClass=UserEnrollmentHistoryRepository::class)
 *
 * @Gedmo\SoftDeleteable(fieldName="deletedAt")
 *
 * @ORM\HasLifecycleCallbacks
 */
class UserEnrollmentHistory implements UserEnrollmentHistoryInterface
{
    use IdAware;
    use Softdeleteable;

    const PAYMENT_OPTION_SINGLE = 'single';
    const PAYMENT_OPTION_RECURRING = 'recurring';

    const SOURCE_LMS = 'lms';
    const SOURCE_HOMEROOM = 'homeroom';
    const SOURCE_GIFT_CODE_PURCHASE = 'gift_code_purchase';

    /**
     * @var int
     *
     * @ORM\Column(name="user_id", type="integer", options={"unsigned"=true})
     */
    protected $userId;

    /**
     * @var int
     *
     * @ORM\Column(name="enrollment_id", type="integer", options={"unsigned"=true})
     */
    protected $enrollmentId;

    /**
     * @var int
     *
     * @ORM\Column(name="bundle_id", type="integer")
     */
    protected $bundleId;

    /**
     * @var string
     *
     * @ORM\Column(name="payment_option", type="string")
     */
    protected $paymentOption;

    /**
     * @var int
     *
     * @ORM\Column(name="voucher_code_id", type="integer")
     */
    protected $voucherCodeId;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="current_period_start", type="datetime", nullable=true)
     */
    protected $currentPeriodStart;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="current_period_end", type="datetime", nullable=true)
     */
    protected $currentPeriodEnd;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="cancelled_at", type="datetime", nullable=true)
     */
    protected $cancelledAt;

    /**
     * @var string
     *
     * @ORM\Column(name="source", type="string")
     */
    protected $source;

    /**
     * @return int
     */
    public function getUserId()
    {
        return $this->userId;
    }

    /**
     * @param  int  $userId
     * @return self
     */
    public function setUserId($userId)
    {
        Assert::that($userId)->integer()->greaterThan(0);
        $this->userId = $userId;

        return $this;
    }

    /**
     * @return int
     */
    public function getEnrollmentId()
    {
        return $this->enrollmentId;
    }

    /**
     * @param  int  $enrollmentId
     * @return self
     */
    public function setEnrollmentId($enrollmentId)
    {
        Assert::that($enrollmentId)->integer()->greaterThan(0);
        $this->enrollmentId = $enrollmentId;

        return $this;
    }

    /**
     * @return int
     */
    public function getBundleId()
    {
        return $this->bundleId;
    }

    /**
     * @param  int  $bundleId
     * @return self
     */
    public function setBundleId($bundleId)
    {
        Assert::that($bundleId)->integer()->greaterThan(0);
        $this->bundleId = $bundleId;

        return $this;
    }

    /**
     * @return string
     */
    public function getPaymentOption()
    {
        return $this->paymentOption;
    }

    /**
     * @param  string  $paymentOption
     * @return self
     */
    public function setPaymentOption($paymentOption)
    {
        Assert::that($paymentOption)->string()->choice($this->getPaymentOptions());
        $this->paymentOption = $paymentOption;

        return $this;
    }

    /**
     * @return string[]
     */
    public function getPaymentOptions()
    {
        return [
            self::PAYMENT_OPTION_RECURRING,
            self::PAYMENT_OPTION_SINGLE
        ];
    }

    /**
     * @return int
     */
    public function getVoucherCodeId()
    {
        return $this->voucherCodeId;
    }

    /**
     * @param  int  $voucherCodeId
     * @return self
     */
    public function setVoucherCodeId($voucherCodeId)
    {
        Assert::that($voucherCodeId)->integer()->greaterThan(0);
        $this->voucherCodeId = $voucherCodeId;

        return $this;
    }

    /**
     * @return \DateTime|null
     */
    public function getCurrentPeriodStart()
    {
        return $this->currentPeriodStart;
    }

    /**
     * @param  \DateTime | null  $currentPeriodStart
     * @return self
     */
    public function setCurrentPeriodStart(\DateTime $currentPeriodStart = null)
    {
        $this->currentPeriodStart = $currentPeriodStart;

        return $this;
    }

    /**
     * @return \DateTime|null
     */
    public function getCurrentPeriodEnd()
    {
        return $this->currentPeriodEnd;
    }

    /**
     * @param  \DateTime | null  $currentPeriodEnd
     * @return self
     */
    public function setCurrentPeriodEnd(\DateTime $currentPeriodEnd = null)
    {
        $this->currentPeriodEnd = $currentPeriodEnd;

        return $this;
    }

    /**
     * @return \DateTime|null
     */
    public function getCancelledAt()
    {
        return $this->cancelledAt;
    }

    /**
     * @param  \DateTime | null  $cancelledAt
     * @return self
     */
    public function setCancelledAt(\DateTime $cancelledAt = null)
    {
        $this->cancelledAt = $cancelledAt;
        return $this;
    }

    /**
     * @return string
     */
    public function getSource()
    {
        return $this->source;
    }

    /**
     * @param  string  $source
     * @return self
     */
    public function setSource($source)
    {
        Assert::that($source)->string()->choice($this->getSourceOptions());
        $this->source = $source;

        return $this;
    }

    /**
     * @return string[]
     */
    public function getSourceOptions()
    {
        return [
            self::SOURCE_LMS,
            self::SOURCE_HOMEROOM,
            self::SOURCE_GIFT_CODE_PURCHASE
        ];
    }
}