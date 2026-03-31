<?php

namespace EssentialEd\Core\Entity\Payment;

use Assert\Assert;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Entity\Common\Subscription;
use Gedmo\Mapping\Annotation as Gedmo;
use EssentialEd\Core\Repository\Payment\UserSubscriptionRepository;

/**
 * @ORM\Table("user_subscription")
 * @ORM\Entity(repositoryClass=UserSubscriptionRepository::class)
 * @Gedmo\SoftDeleteable(fieldName="deletedAt")
 */
class UserSubscription extends Subscription implements UserSubscriptionInterface
{
    /** @var string  */
    const GRACE_PERIOD = '5 days'; /** TODO: This should be based on a configuration value */

    /**
     * @var UserEnrollmentInterface
     * @ORM\OneToOne(targetEntity=UserEnrollment::class, mappedBy="subscription")
     */
    protected $enrollment;

    /**
     * @var Collection
     * @ORM\OneToMany(targetEntity=SubscriptionCancellation::class, mappedBy="subscription", cascade={"persist"})
     */
    protected $cancellations;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="service_period_start", type="datetime", nullable=true)
     */
    protected $servicePeriodStart;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="expires_at", type="datetime", nullable=true)
     */
    protected $expiresAt;

    /**
     * @var Boolean
     *
     * @ORM\Column(name="grace_period", type="boolean")
     */
    protected $gracePeriod = false;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="payment_failed_at", type="datetime", nullable=true)
     */
    protected $paymentFailedAt;

    /**
     * @var Collection | \EssentialEd\Core\Entity\Payment\UserPayment[]
     * @ORM\OneToMany(targetEntity=UserPayment::class, mappedBy="subscription", cascade={"persist"})
     * @ORM\OrderBy({"createdAt" = "ASC"})
     */
    protected $payments;

    protected $planId;

    public function __construct()
    {
        $this->cancellations = new ArrayCollection();
        $this->payments = new ArrayCollection();
    }

    /**
     * @return Collection
     */
    public function getCancellations()
    {
        return $this->cancellations;
    }

    /**
     * @param Collection $cancellations
     * @return UserSubscription
     */
    public function setCancellations($cancellations)
    {
        $this->cancellations = $cancellations;
        return $this;
    }

    /**
     * @return UserEnrollmentInterface
     */
    public function getEnrollment()
    {
        return $this->enrollment;
    }

    /**
     * @return \DateTime|null
     */
    public function getExpiresAt()
    {
        return $this->expiresAt;
    }

    public function getExpiresAtFormatted($format)
    {
        if ($this->expiresAt instanceof \DateTime) {
            return $this->expiresAt->format($format);
        }
    }

    /**
     * @return \DateTime|null
     */
    public function getServicePeriodStart()
    {
        return $this->servicePeriodStart;
    }

    /**
     * @param $format
     * @return string|void
     */
    public function getServicePeriodStartFormatted($format)
    {
        if ($this->servicePeriodStart instanceof \DateTime) {
            return $this->servicePeriodStart->format($format);
        }
    }

    /**
     * @param \DateTime|null $expiresAt
     * @return self
     */
    public function setServicePeriodStart($servicePeriodStart)
    {
        Assert::thatNullOr($servicePeriodStart)->isInstanceOf(\DateTime::class);

        $this->servicePeriodStart = $servicePeriodStart;
        return $this;
    }

    /**
     * @return bool
     */
    public function getGracePeriod()
    {
        return $this->gracePeriod;
    }

    /**
     * @param boolean $gracePeriod
     * @return self
     */
    public function setGracePeriod($gracePeriod)
    {
        $this->gracePeriod = $gracePeriod;
        return $this;
    }

    /**
     * @param \DateTime|null $expiresAt
     * @return self
     */
    public function setExpiresAt($expiresAt)
    {
        Assert::thatNullOr($expiresAt)->isInstanceOf(\DateTime::class);

        $this->expiresAt = $expiresAt;
        return $this;
    }

    /**
     * @return \DateTime|null
     */
    public function getPaymentFailedAt()
    {
        return $this->paymentFailedAt;
    }

    /**
     * @param $format
     * @return string|void
     */
    public function getPaymentFailedAtFormatted($format)
    {
        if ($this->paymentFailedAt instanceof \DateTime) {
            return $this->paymentFailedAt->format($format);
        }
    }

    /**
     * @param \DateTime|null $paymentFailedAt
     * @return self
     */
    public function setPaymentFailedAt($paymentFailedAt)
    {
        Assert::thatNullOr($paymentFailedAt)->isInstanceOf(\DateTime::class);

        $this->paymentFailedAt = $paymentFailedAt;
        return $this;
    }

    /**
     * @param $format
     * @return string|void
     */
    public function getCreatedAtFormatted($format)
    {
        if ($this->createdAt instanceof \DateTime) {
            return $this->createdAt->format($format);
        }
    }

    /**
     * @param $format
     * @return string|void
     */
    public function getUpdatedAtFormatted($format)
    {
        if ($this->updatedAt instanceof \DateTime) {
            return $this->updatedAt->format($format);
        }
    }

    /**
     * @return Collection | \EssentialEd\Core\Entity\Payment\UserPaymentInterface[]
     */
    public function getPayments()
    {
        return $this->payments;
    }

    /**
     * @param Collection | \EssentialEd\Core\Entity\Payment\UserPaymentInterface[] $payments
     * @return self
     */
    public function setPayments($payments)
    {
        $this->payments = $payments;
        return $this;
    }

    /**
     * @return \EssentialEd\Core\Entity\Payment\UserPaymentInterface
     */
    public function getLastPayment()
    {
        return $this->payments ? $this->payments->last() : null;
    }

    /**
     * @return bool
     */
    public function isActive()
    {
        return $this->getGracePeriod() ? !$this->isGracePeriodExpired() :
            is_null($this->getExpiresAt()) || !$this->isExpired();
    }

    /**
     * @return bool
     */
    public function isGracePeriodExpired()
    {
        $gracePeriodEndDate = $this->getGracePeriodEndDate();

        $now = new \DateTime();
        return $gracePeriodEndDate && $gracePeriodEndDate <= $now;
    }

    /**
     * @return bool
     */
    public function isExpired()
    {
        $now = new \DateTime();
        return $this->getExpiresAt() < $now;
    }

    /**
     * @return bool
     */
    public function isPendingPaymentExpired()
    {
        $payment = $this->getLastPayment();
        return $payment && $payment->isPending() && $this->isGracePeriodExpired();
    }

    /**
     * @return \DateTime|false
     */
    public function getGracePeriodEndDate()
    {
        $payment = $this->getLastPayment();
        $gracePeriod = self::GRACE_PERIOD;
        $date = clone $this->getExpiresAt();

        if ($payment && $payment->isPending()) {
            $gracePeriod = UserPayment::getGracePeriodPendingPaymentDays();
            $date = clone $this->getServicePeriodStart();
        } elseif (!$this->getGracePeriod() || is_null($this->getExpiresAt()) || !$this->isExpired()) {
            return false;
        }

        return $date->add(\DateInterval::createFromDateString($gracePeriod));
    }

    /**
     * @return false|int
     */
    public function getGracePeriodDaysLeft()
    {
        if ($this->isGracePeriodExpired() || !$this->getGracePeriodEndDate()) {
            return 0;
        }

        $now = new \DateTime();
        $gracePeriodEndDate = clone $this->getGracePeriodEndDate();
        $gracePeriodEnds = $gracePeriodEndDate->diff($now);
        return $gracePeriodEnds->days;
    }

    public function setPlanId($planId)
    {
        $this->planId = $planId;
        return $this;
    }

    public function getPlanId()
    {
        return $this->planId;
    }

    public static function getGracePeriodDays()
    {
        return self::GRACE_PERIOD;
    }
}
