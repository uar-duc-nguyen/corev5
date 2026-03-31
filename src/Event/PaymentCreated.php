<?php

namespace EssentialEd\Core\Event;

use EssentialEd\Core\Entity\Payment\UserPaymentInterface;

/**
 * Class PaymentCreated
 * @package EssentialEd\Core\Event
 */
class PaymentCreated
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
