<?php

namespace EssentialEd\Core\Validator;

use EssentialEd\Core\Entity\Payment\UserPaymentInterface;
use EssentialEd\Core\Repository\Platform\UserRepository;

class PaymentValidator implements PaymentValidatorInterface
{
    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function validate(UserPaymentInterface $payment)
    {
        if (empty($payment->getUserId()) || !$this->userRepository->find($payment->getUserId())) {
            return false;
        }

        return true;
    }
}
