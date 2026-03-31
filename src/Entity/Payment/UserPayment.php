<?php

namespace EssentialEd\Core\Entity\Payment;

use Assert\InvalidArgumentException;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Common\PaymentGatewayInterface;
use Gedmo\Mapping\Annotation as Gedmo;
use EssentialEd\Core\Repository\Payment\UserPaymentRepository;
use Assert\Assert;

/**
 * @ORM\Table("user_payment")
 * @ORM\Entity(repositoryClass=UserPaymentRepository::class)
 */
class UserPayment implements UserPaymentInterface
{
    use IdAware;

    const STATUS_PAID = 'paid';
    const STATUS_FAILED = 'failed';
    const STATUS_PENDING = 'pending';

    const GRACE_PERIOD_PENDING = '20 days';

    /**
     * @var int
     *
     * @ORM\Column(name="user_id", type="integer", options={"unsigned"=true})
     */
    protected $userId;

    /**
     * @var string
     *
     * @ORM\Column(name="status", type="string")
     */
    protected $status = self::STATUS_PAID;

    /**
     * @var string
     *
     * @ORM\Column(name="gateway_type", type="string")
     */
    protected $gatewayType;

    /**
     * @var string
     *
     * @ORM\Column(name="gateway_transaction_id", type="string", nullable=true)
     */
    protected $gatewayTransactionId;

    /**
     * @var string
     *
     * @ORM\Column(name="gateway_order_id", type="string", nullable=true)
     */
    protected $gatewayOrderId;

    /**
     * @var string
     *
     * @ORM\Column(name="gateway_subscription_id", type="string", nullable=true)
     */
    protected $gatewaySubscriptionId;

    /**
     * @var float
     *
     * @ORM\Column(name="tax_amount", type="decimal", precision=10, scale=2, options={"unsigned"=true})
     */
    protected $taxAmount;

    /**
     * @var string
     *
     * @ORM\Column(name="billing_zip_code", type="string", nullable=true)
     */
    protected $billingZipCode;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="created_at", type="datetime")
     * @Gedmo\Timestampable(on="create")
     */
    protected $createdAt;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="paid_at", type="datetime")
     */
    protected $paidAt;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="failed_at", type="datetime")
     */
    protected $failedAt;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="service_period_start", type="datetime", nullable=true)
     */
    protected $servicePeriodStart;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="service_period_end", type="datetime", nullable=true)
     */
    protected $servicePeriodEnd;

    /**
     * @var string
     *
     * @ORM\Column(name="payment_identifier_type", type="string", nullable=true)
     */
    protected $paymentIdentifierType;

    /**
     * @var string
     *
     * @ORM\Column(name="payment_identifier_value", type="string", nullable=true)
     */
    protected $paymentIdentifierValue;

    /**
     * @var string
     *
     * @ORM\Column(name="avatax_document_code", type="string", nullable=true)
     */
    protected $avaTaxDocumentCode;

    /**
     * @var UserEnrollmentInterface|null
     * @ORM\ManyToOne(targetEntity=UserEnrollment::class, cascade={"persist"})
     * @ORM\JoinColumn(name="user_enrollment_id")
     */
    protected $enrollment;

    /**
     * @var UserSubscriptionInterface|null
     * @ORM\ManyToOne(targetEntity=UserSubscription::class, cascade={"persist"})
     * @ORM\JoinColumn(name="user_subscription_id")
     */
    protected $subscription;

    /**
     * @var float
     *
     * @ORM\Column(name="subtotal", type="decimal", precision=10, scale=2, options={"unsigned"=true})
     */
    protected $subtotal;

    /**
     * @var boolean
     *
     * @ORM\Column(name="renewed", type="boolean")
     */
    protected $renewed;

    /**
     * @return int
     */
    public function getUserId()
    {
        return $this->userId;
    }

    /**
     * @param int $userId
     * @return UserPayment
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
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * @param string $status
     * @return UserPayment
     */
    public function setStatus($status)
    {
        Assert::that($status)->string()->inArray([self::STATUS_PAID, self::STATUS_FAILED, self::STATUS_PENDING]);

        $this->status = $status;
        return $this;
    }

    /**
     * @return string
     */
    public function getGatewayType()
    {
        return $this->gatewayType;
    }

    /**
     * @param string $gatewayType
     * @return UserPayment
     */
    public function setGatewayType($gatewayType)
    {
        Assert::that($gatewayType)->inArray($this->getGatewayTypes());

        $this->gatewayType = $gatewayType;
        return $this;
    }

    /**
     * @return string
     */
    public function getGatewayTransactionId()
    {
        return $this->gatewayTransactionId;
    }

    /**
     * @param string $gatewayTransactionId
     * @return UserPayment
     */
    public function setGatewayTransactionId($gatewayTransactionId)
    {
        $this->gatewayTransactionId = $gatewayTransactionId;
        return $this;
    }

    /**
     * @return string
     */
    public function getGatewayOrderId()
    {
        return $this->gatewayOrderId;
    }

    /**
     * @param string $gatewayOrderId
     * @return UserPayment
     */
    public function setGatewayOrderId($gatewayOrderId)
    {
        $this->gatewayOrderId = $gatewayOrderId;
        return $this;
    }

    /**
     * @return string
     */
    public function getGatewaySubscriptionId()
    {
        return $this->gatewaySubscriptionId;
    }

    /**
     * @param string $gatewaySubscriptionId
     * @return UserPayment
     */
    public function setGatewaySubscriptionId($gatewaySubscriptionId)
    {
        Assert::that($gatewaySubscriptionId)->nullOr()->string();

        $this->gatewaySubscriptionId = $gatewaySubscriptionId;
        return $this;
    }

    /**
     * @return float
     */
    public function getTaxAmount()
    {
        return $this->taxAmount;
    }

    /**
     * @param float $taxAmount
     * @return UserPayment
     */
    public function setTaxAmount($taxAmount)
    {
        try {
            Assert::that($taxAmount)->notNull()->float()->greaterOrEqualThan(0);
        } catch (InvalidArgumentException $e) {
            Assert::that($taxAmount)->notNull()->integer()->greaterOrEqualThan(0);
        }

        $this->taxAmount = $taxAmount;
        return $this;
    }

    /**
     * @return string
     */
    public function getBillingZipCode()
    {
        return $this->billingZipCode;
    }

    /**
     * @param string $billingZipCode
     * @return UserPayment
     */
    public function setBillingZipCode($billingZipCode)
    {
        $this->billingZipCode = $billingZipCode;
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
     * @param UserSubscriptionInterface $subscription
     * @return UserPayment
     */
    public function setSubscription(UserSubscriptionInterface $subscription)
    {
        $this->subscription = $subscription;
        return $this;
    }

    /**
     * @return UserEnrollmentInterface|null
     */
    public function getEnrollment()
    {
        return $this->enrollment;
    }

    /**
     * @param UserEnrollmentInterface $enrollment
     * @return UserPayment
     */
    public function setEnrollment(UserEnrollmentInterface $enrollment)
    {
        $this->enrollment = $enrollment;
        return $this;
    }

    /**
     * @return \DateTime
     */
    public function getCreatedAt()
    {
        return $this->createdAt;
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
     * @param \DateTime $createdAt
     * @return UserPayment
     */
    public function setCreatedAt(\DateTime $createdAt)
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    /**
     * @return \DateTime
     */
    public function getPaidAt()
    {
        return $this->paidAt;
    }

    /**
     * @param $format
     * @return string|void
     */
    public function getPaidAtFormatted($format)
    {
        if ($this->paidAt instanceof \DateTime) {
            return $this->paidAt->format($format);
        }
    }

    /**
     * @param \DateTime | null $paidAt
     * @return UserPayment
     */
    public function setPaidAt(\DateTime $paidAt = null)
    {
        $this->paidAt = $paidAt;
        return $this;
    }

    /**
     * @return \DateTime
     */
    public function getFailedAt()
    {
        return $this->failedAt;
    }

    /**
     * @param $format
     * @return string|void
     */
    public function getFailedAtFormatted($format)
    {
        if ($this->failedAt instanceof \DateTime) {
            return $this->failedAt->format($format);
        }
    }

    /**
     * @param \DateTime | null $failedAt
     * @return UserPayment
     */
    public function setFailedAt(\DateTime $failedAt = null)
    {
        $this->failedAt = $failedAt;
        return $this;
    }

    /**
     * @return array<string>
     */
    public function getGatewayTypes()
    {
        return [
            PaymentGatewayInterface::GATEWAY_TYPE_STRIPE,
            PaymentGatewayInterface::GATEWAY_TYPE_PAYPAL,
        ];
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
     * @param \DateTime $servicePeriodStart
     * @return self
     */
    public function setServicePeriodStart(\DateTime $servicePeriodStart)
    {
        $this->servicePeriodStart = $servicePeriodStart;
        return $this;
    }

    /**
     * @return \DateTime|null
     */
    public function getServicePeriodEnd()
    {
        return $this->servicePeriodEnd;
    }

    public function getServicePeriodEndFormatted($format)
    {
        if ($this->servicePeriodEnd instanceof \DateTime) {
            return $this->servicePeriodEnd->format($format);
        }
    }

    /**
     * @param \DateTime $servicePeriodEnd
     * @return self
     */
    public function setServicePeriodEnd(\DateTime $servicePeriodEnd)
    {
        $this->servicePeriodEnd = $servicePeriodEnd;
        return $this;
    }

    /**
     * @return float
     */
    public function getSubtotal()
    {
        return $this->subtotal;
    }

    /**
     * @param float $subtotal
     * @return self
     */
    public function setSubtotal($subtotal)
    {
        $this->subtotal = $subtotal;
        return $this;
    }

    /**
     * @return string
     */
    public function getPaymentIdentifierType()
    {
        return $this->paymentIdentifierType;
    }

    /**
     * @param string $paymentIdentifierType
     * @return self
     */
    public function setPaymentIdentifierType($paymentIdentifierType)
    {
        $this->paymentIdentifierType = $paymentIdentifierType;
        return $this;
    }

    /**
     * @return string
     */
    public function getPaymentIdentifierValue()
    {
        return $this->paymentIdentifierValue;
    }

    /**
     * @param string $paymentIdentifierValue
     * @return self
     */
    public function setPaymentIdentifierValue($paymentIdentifierValue)
    {
        $this->paymentIdentifierValue = $paymentIdentifierValue;
        return $this;
    }

    /**
     * @return string
     */
    public function getAvaTaxDocumentCode()
    {
        return $this->avaTaxDocumentCode;
    }

    /**
     * @param string $paymentIdentifierType
     * @return self
     */
    public function setAvaTaxDocumentCode($avaTaxDocumentCode)
    {
        $this->avaTaxDocumentCode = $avaTaxDocumentCode;
        return $this;
    }

    /*
     * @return float
     */
    public function getPrice()
    {
        return number_format($this->getSubtotal(), 2, '.', '');
    }

    /*
     * @return float
     */
    public function getTotal()
    {
        return number_format($this->getSubtotal() + $this->getTaxAmount(), 2, '.', '');
    }

    /*
     * @return boolean
     */
    public function isRenewed()
    {
        return $this->renewed;
    }

    /*
     * @return self
     */
    public function setRenewed($renewed)
    {
        $this->renewed = $renewed;
        return $this;
    }

    /**
     * @return \DateTime
     */
    public function getDate()
    {
        return $this->getStatus() == self::STATUS_PAID ? $this->getPaidAt() : $this->getFailedAt();
    }

    /**
     * @return bool
     */
    public function isPending()
    {
        return $this->getStatus() == self::STATUS_PENDING;
    }

    /**
     * @return bool
     */
    public function isPaid()
    {
        return $this->getStatus() == self::STATUS_PAID;
    }

    /**
     * @return bool
     */
    public function isFailed()
    {
        return $this->getStatus() == self::STATUS_FAILED;
    }

    /**
     * @param $payment_status
     * @return string
     */
    public static function translatePaypalPaymentStatus($payment_status)
    {
        switch (ucfirst(strtolower($payment_status))) {
            case 'Completed':
                $status = UserPayment::STATUS_PAID;
                break;
            case 'Pending':
                $status = UserPayment::STATUS_PENDING;
                break;
            case 'Failed':
            case 'Voided':
                $status = UserPayment::STATUS_FAILED;
                break;
            default:
                $status = UserPayment::STATUS_PENDING;
        }

        return $status;
    }

    public static function getGracePeriodPendingPaymentDays()
    {
        return self::GRACE_PERIOD_PENDING;
    }
}
