<?php

namespace EssentialEd\Core\Event;

use EssentialEd\Core\Entity\Payment\UserPaymentInterface;

/**
 * Class PaymentUpdated
 * @package EssentialEd\Core\Event
 */
class PaymentUpdated
{
    /**
     * @var UserPaymentInterface
     */
    public $payment;

    /**
     * @var array 
     */
    public $context = [];

    public function __construct(UserPaymentInterface $payment, array $context = [])
    {
        $this->payment = $payment;
        $this->context = $context;
    }
}
