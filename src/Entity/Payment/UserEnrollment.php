<?php

namespace EssentialEd\Core\Entity\Payment;

use Assert\InvalidArgumentException;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Entity\Platform\UserEnrollmentHistory;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\Softdeleteable;
use EssentialEd\Core\Entity\Traits\Timestampable;
use Gedmo\Mapping\Annotation as Gedmo;
use EssentialEd\Core\Repository\Payment\UserEnrollmentRepository;
use Assert\Assert;

/**
 * @ORM\Table("user_enrollment")
 * @ORM\Entity(repositoryClass=UserEnrollmentRepository::class)
 * @Gedmo\SoftDeleteable(fieldName="deletedAt")
 */
class UserEnrollment implements UserEnrollmentInterface
{
    use IdAware;
    use Timestampable;
    use Softdeleteable;

    /**
     * @var int
     *
     * @ORM\Column(name="user_id", type="integer", options={"unsigned"=true})
     */
    protected $userId;

    /**
     * @var string
     *
     * @ORM\Column(name="bundle_uuid", type="string")
     */
    protected $bundleUuid;

    /**
     * @var float
     *
     * @ORM\Column(name="base_price", type="decimal", precision=10, scale=2, options={"unsigned"=true})
     */
    protected $basePrice;

    /**
     * @var float
     *
     * @ORM\Column(name="discount_amount", type="decimal", precision=10, scale=2, options={"unsigned"=true})
     */
    protected $discountAmount;

    /**
     * @var string
     *
     * @ORM\Column(name="discount_uuid", type="string", nullable=true)
     */
    protected $discountUuid;

    /**
     * @var UserSubscriptionInterface|null
     * @ORM\ManyToOne(targetEntity=UserSubscription::class, cascade={"persist"})
     * @ORM\JoinColumn(name="user_subscription_id")
     */
    protected $subscription;

    /**
     * @ORM\Column(name="lifetime_access", type="boolean")
     */
    protected $isLifetimeAccess;

    /**
     * @ORM\Column(name="trial", type="boolean")
     */
    protected $isTrial;

    /**
     * @ORM\Column(name="created_by_admin", type="boolean")
     */
    protected $isCreatedByAdmin;

    /**
     * @ORM\OneToOne(targetEntity=UserPayment::class, mappedBy="enrollment")
     */
    protected $lifetimePayment;

    /**
     * @return bool
     */
    public function isLifetimeAccess()
    {
        return $this->isLifetimeAccess;
    }

    /**
     * @param boolean $isLifetimeAccess
     * @return UserEnrollment
     */
    public function setLifetimeAccess($isLifetimeAccess)
    {
        $this->isLifetimeAccess = $isLifetimeAccess;
        return $this;
    }

    /**
     * @return bool
     */
    public function isTrial()
    {
        return $this->isTrial;
    }

    /**
     * @param boolean $isTrial
     * @return UserEnrollment
     */
    public function setTrial($isTrial)
    {
        $this->isTrial = $isTrial;
        return $this;
    }

    /**
     * @return bool
     */
    public function isCreatedByAdmin()
    {
        return $this->isCreatedByAdmin;
    }

    /**
     * @param boolean $isCreatedByAdmin
     * @return UserEnrollment
     */
    public function setCreatedByAdmin($isCreatedByAdmin)
    {
        $this->isCreatedByAdmin = $isCreatedByAdmin;
        return $this;
    }

    /**
     * @return bool
     */
    public function isRecurring()
    {
        return !$this->isLifetimeAccess();
    }

    /**
     * @return int
     */
    public function getUserId()
    {
        return $this->userId;
    }

    /**
     * @param int $userId
     * @return UserEnrollment
     */
    public function setUserId($userId)
    {
        Assert::that($userId)->integer()->greaterThan(0);

        $this->userId = $userId;
        return $this;
    }

    /**
     * @return string
     */
    public function getBundleUuid()
    {
        return $this->bundleUuid;
    }

    /**
     * @param string $bundleUuid
     * @return UserEnrollment
     */
    public function setBundleUuid($bundleUuid)
    {
        Assert::that($bundleUuid)->uuid();

        $this->bundleUuid = $bundleUuid;
        return $this;
    }

    /**
     * @return float
     */
    public function getBasePrice()
    {
        return $this->basePrice;
    }

    /**
     * @param float $basePrice
     * @return UserEnrollment
     */
    public function setBasePrice($basePrice)
    {
        try {
            Assert::that($basePrice)->notNull()->float()->greaterOrEqualThan(0);
        } catch (InvalidArgumentException $e) {
            Assert::that($basePrice)->notNull()->float()->greaterOrEqualThan(0);
        }

        $this->basePrice = $basePrice;
        return $this;
    }

    /**
     * @return float
     */
    public function getDiscountAmount()
    {
        return $this->discountAmount;
    }

    /**
     * @param float $discountAmount
     * @return UserEnrollment
     */
    public function setDiscountAmount($discountAmount)
    {
        try {
            Assert::that($discountAmount)->notNull()->float()->greaterOrEqualThan(0);
        } catch (InvalidArgumentException $e) {
            Assert::that($discountAmount)->notNull()->float()->greaterOrEqualThan(0);
        }

        $this->discountAmount = $discountAmount;
        return $this;
    }

    /**
     * @return string
     */
    public function getDiscountUuid()
    {
        return $this->discountUuid;
    }

    /**
     * @param string $discountUuid
     * @return UserEnrollment
     */
    public function setDiscountUuid($discountUuid)
    {
        Assert::thatNullOr($discountUuid)->uuid();

        $this->discountUuid = $discountUuid;
        return $this;
    }

    /**
     * @return UserSubscriptionInterface|null
     */
    public function getSubscription()
    {
        return $this->subscription;
    }

    /**
     * @param UserSubscriptionInterface|null $subscription
     * @return UserEnrollment
     */
    public function setSubscription($subscription)
    {
        $this->subscription = $subscription;
        return $this;
    }

    /**
     * @return float
     */
    public function getPrice()
    {
        return number_format(($this->getBasePrice() - $this->getDiscountAmount()), 2, '.', '');
    }

    /**
     * @return UserPaymentInterface|null
     */
    public function getLifetimePayment()
    {
        if ($this->isLifetimeAccess()) {
            return $this->lifetimePayment;
        }

        return null;
    }

    public function getPlatformHistoryData()
    {
        $data = [
            'userId' => $this->userId,
            'enrollmentId' => $this->id,
            'bundleUuid' => $this->bundleUuid,
            'paymentOption' => $this->isLifetimeAccess() ? UserEnrollmentHistory::PAYMENT_OPTION_SINGLE : UserEnrollmentHistory::PAYMENT_OPTION_RECURRING,
            'currentPeriodStart' => !$this->isLifetimeAccess() ? $this->getSubscription()->getCreatedAt() : $this->getCreatedAt(),
            'currentPeriodEnd' => !$this->isLifetimeAccess() ? $this->getSubscription()->getExpiresAt() : null,
            'deletedAt' => $this->getDeletedAt(),
            'cancelledAt' => !$this->isLifetimeAccess() ? $this->getSubscription()->getCancelledAt() : null
        ];

        return $data;
    }

    /**
     * @return bool
     */
    public function isLifetimePaymentPending()
    {
        $payment = $this->getLifetimePayment();
        return $payment && $payment->isPending();
    }

    /**
     * @return bool
     */
    public function isLifetimePaymentPaid()
    {
        if ($payment = $this->getLifetimePayment()) {
            if ($payment->isPaid()) {
                return true;
            } elseif ($payment->isPending() && !$this->isLifetimePendingPaymentExpired($payment)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param UserPaymentInterface|null $payment
     * @return bool
     */
    public function isLifetimePendingPaymentExpired($payment = null)
    {
        if (!$payment) {
            $payment = $this->getLifetimePayment();
        }

        if ($payment->isPending()) {
            $gracePeriod = UserPayment::getGracePeriodPendingPaymentDays();
            $date = clone $payment->getPaidAt();
            $gracePeriodEndDate = $date->add(\DateInterval::createFromDateString($gracePeriod));
            $now = new \DateTime();
            return $gracePeriodEndDate <= $now;
        }

        return false;
    }
}
