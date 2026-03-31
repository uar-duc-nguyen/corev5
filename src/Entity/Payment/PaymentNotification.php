<?php

namespace EssentialEd\Core\Entity\Payment;

abstract class PaymentNotification
{
    /**
     * @var boolean
     */
    protected $isProcessed;

    /**
     * @var UserPaymentInterface
     */
    protected $payment;

    /**
     * @var UserSubscriptionInterface
     */
    protected $subscription;

    /**
     * @var Invoice
     */
    protected $invoice;

    /**
     * @var bool
     */
    protected $draftOrderProcessingRequired = false;

    public function __construct()
    {
        $this->isProcessed = false;
    }

    /**
     * @return boolean
     */
    public function isProcessed()
    {
        return $this->isProcessed;
    }

    /**
     * @param boolean $isProcessed
     * @return PaymentNotification
     */
    public function setProcessed($isProcessed)
    {
        $this->isProcessed = $isProcessed;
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
     * @return PaymentNotification
     */
    public function setPayment($payment)
    {
        $this->payment = $payment;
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
     * @return PaymentNotification
     */
    public function setSubscription($subscription)
    {
        $this->subscription = $subscription;
        return $this;
    }

    /**
     * @return Invoice|null
     */
    public function getInvoice()
    {
        return $this->invoice;
    }

    /**
     * @param Invoice $invoice
     * @return PaymentNotification
     */
    public function setInvoice($invoice)
    {
        $this->invoice = $invoice;
        return $this;
    }

    /**
     * @param bool $draftOrderProcessingRequired
     *
     * @return PaymentNotification
     */
    public function setDraftOrderProcessingRequired($draftOrderProcessingRequired)
    {
        $this->draftOrderProcessingRequired = $draftOrderProcessingRequired;
        return $this;
    }

    /**
     * @return bool
     */
    public function isDraftOrderProcessingRequired()
    {
        return $this->draftOrderProcessingRequired;
    }
}
