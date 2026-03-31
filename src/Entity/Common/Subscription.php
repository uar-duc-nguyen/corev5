<?php

namespace EssentialEd\Core\Entity\Common;

use Assert\Assert;
use Assert\InvalidArgumentException;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\Softdeleteable;
use EssentialEd\Core\Entity\Traits\Timestampable;

abstract class Subscription implements SubscriptionInterface, PaymentGatewayInterface
{
    use IdAware;
    use Timestampable;
    use Softdeleteable;

    const PAYMENT_GATEWAY_STRIPE = 'stripe';
    const PAYMENT_GATEWAY_PAYPAL = 'paypal';

    const PAYMENT_IDENTIFIER_TYPE_EMAIL = 'email';

    const PAYMENT_IDENTIFIER_TYPE_MASTERCARD = 'mastercard';
    const PAYMENT_IDENTIFIER_TYPE_VISA = 'visa';
    const PAYMENT_IDENTIFIER_TYPE_DISCOVER = 'discover';
    const PAYMENT_IDENTIFIER_TYPE_AMEX = 'amex';

    const PAYMENT_IDENTIFIER_TYPE_DINERS_CLUB = 'diners';
    const PAYMENT_IDENTIFIER_TYPE_JCB = 'jcb';
    const PAYMENT_IDENTIFIER_TYPE_UNION_PAY = 'unionpay';

    const PAYMENT_IDENTIFIER_TYPE_OTHER = 'other';

    const CANCELLATION_TYPE_CANCELLED = 'cancelled';
    const CANCELLATION_TYPE_MISSING_PAYMENT = 'missing_payment';
    const CANCELLATION_TYPE_FAILED_PAYMENT = 'failed_payment';

    /**
     * @var int
     *
     * @ORM\Column(name="user_id", type="integer", options={"unsigned"=true})
     */
    protected $userId;

    /**
     * @var string
     *
     * @ORM\Column(name="gateway_type", type="string")
     */
    protected $gatewayType;

    /**
     * @var string
     *
     * @ORM\Column(name="gateway_subscription_id", type="string")
     */
    protected $gatewaySubscriptionId;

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
     * @var float
     *
     * @ORM\Column(name="estimated_tax", type="decimal", precision=10, scale=2, options={"unsigned"=true})
     */
    protected $estimatedTax;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="cancelled_at", type="datetime", nullable=true)
     */
    protected $cancelledAt;

    /**
     * @return int
     */
    public function getUserId()
    {
        return $this->userId;
    }

    /**
     * @param int $userId
     * @return self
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
    public function getGatewayType()
    {
        return $this->gatewayType;
    }

    /**
     * @param string $gatewayType
     * @return self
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
    public function getGatewaySubscriptionId()
    {
        return $this->gatewaySubscriptionId;
    }

    /**
     * @param string $gatewaySubscriptionId
     * @return self
     */
    public function setGatewaySubscriptionId($gatewaySubscriptionId)
    {
        Assert::that($gatewaySubscriptionId)->notNull()->string();

        $this->gatewaySubscriptionId = $gatewaySubscriptionId;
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
        //EEC-7878
        //Assert::that($paymentIdentifierType)->inArray($this->getPaymentIdentifierTypes());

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
        if ($this->getPaymentIdentifierType() == self::PAYMENT_IDENTIFIER_TYPE_EMAIL) {
            Assert::that($paymentIdentifierValue)->notNull()->email();
        } elseif (!empty($this->getPaymentIdentifierType())) {
            //EEC-7878
            //Assert::that($paymentIdentifierValue)->notNull()->string()->integerish()->length(4);
        }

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

    /**
     * @return float
     */
    public function getEstimatedTax()
    {
        return $this->estimatedTax;
    }

    /**
     * @param float $estimatedTax
     * @return self
     */
    public function setEstimatedTax($estimatedTax)
    {
        try {
            Assert::that($estimatedTax)->notNull()->float()->greaterOrEqualThan(0);
        } catch (InvalidArgumentException $e) {
            Assert::that($estimatedTax)->notNull()->integer()->greaterOrEqualThan(0);
        }

        $this->estimatedTax = $estimatedTax;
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
     * @param $format
     * @return string|void
     */
    public function getCancelledAtFormatted($format)
    {
        if ($this->cancelledAt instanceof \DateTime) {
            return $this->cancelledAt->format($format);
        }
    }

    /**
     * @param \DateTime|null $cancelledAt
     * @return self
     */
    public function setCancelledAt($cancelledAt)
    {
        Assert::thatNullOr($cancelledAt)->isInstanceOf(\DateTime::class);

        $this->cancelledAt = $cancelledAt;
        return $this;
    }

    public function getPaymentIdentifierTypes()
    {
        return [
            self::PAYMENT_IDENTIFIER_TYPE_EMAIL,
            self::PAYMENT_IDENTIFIER_TYPE_MASTERCARD,
            self::PAYMENT_IDENTIFIER_TYPE_VISA,
            self::PAYMENT_IDENTIFIER_TYPE_DISCOVER,
            self::PAYMENT_IDENTIFIER_TYPE_AMEX,
            self::PAYMENT_IDENTIFIER_TYPE_DINERS_CLUB,
            self::PAYMENT_IDENTIFIER_TYPE_JCB,
            self::PAYMENT_IDENTIFIER_TYPE_UNION_PAY,
            self::PAYMENT_IDENTIFIER_TYPE_OTHER,
        ];
    }

    public function getGatewayTypes()
    {
        return [
            PaymentGatewayInterface::GATEWAY_TYPE_STRIPE,
            PaymentGatewayInterface::GATEWAY_TYPE_PAYPAL,
        ];
    }
}
