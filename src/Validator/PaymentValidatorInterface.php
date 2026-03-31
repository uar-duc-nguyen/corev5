<?php

namespace EssentialEd\Core\Validator;

use EssentialEd\Core\Entity\Payment\UserPaymentInterface;

interface PaymentValidatorInterface
{
    public function validate(UserPaymentInterface $payment);
}
