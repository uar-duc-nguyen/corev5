<?php

namespace EssentialEd\Core\Entity\Payment;

use Assert\InvalidArgumentException;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Common\PaymentGatewayInterface;
use Gedmo\Mapping\Annotation as Gedmo;
use EssentialEd\Core\Repository\Payment\SubscriptionCancellationRepository;
use Assert\Assert;

/**
 * @ORM\Table("subscription_cancellation")
 * @ORM\Entity(repositoryClass=SubscriptionCancellationRepository::class)
 */
class SubscriptionCancellation implements SubscriptionCancellationInterface
{
    use IdAware;

    /**
     * @var UserPaymentInterface|null
     * @ORM\ManyToOne(targetEntity=UserPayment::class, cascade={"persist"})
     * @ORM\JoinColumn(name="user_payment_id")
     */
    protected $payment;

    /**
     * @var UserSubscriptionInterface|null
     * @ORM\ManyToOne(targetEntity=UserSubscription::class, cascade={"persist"})
     * @ORM\JoinColumn(name="user_subscription_id")
     */
    protected $subscription;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="cancelled_at", type="datetime")
     */
    protected $cancelledAt;

    /**
     * @return UserSubscriptionInterface|null
     */
    public function getSubscription()
    {
        return $this->subscription;
    }

    /**
     * @param UserSubscriptionInterface $subscription
     * @return self
     */
    public function setSubscription(UserSubscriptionInterface $subscription)
    {
        $this->subscription = $subscription;
        return $this;
    }

    /**
     * @return UserPaymentInterface|null
     */
    public function getPayment()
    {
        return $this->payment;
    }

    /**
     * @param UserPaymentInterface $payment
     * @return self
     */
    public function setPayment(UserPaymentInterface $payment)
    {
        $this->payment = $payment;
        return $this;
    }

    /**
     * @return \DateTime
     */
    public function getCancelledAt()
    {
        return $this->cancelledAt;
    }

    /**
     * @param \DateTime $cancelledAt
     * @return self
     */
    public function setCancelledAt(\DateTime $cancelledAt)
    {
        $this->cancelledAt = $cancelledAt;
        return $this;
    }
}
