<?php

namespace EssentialEd\Core\Validator;

use EssentialEd\Core\Entity\Payment\UserSubscriptionInterface;

interface SubscriptionValidatorInterface
{
    public function validate(UserSubscriptionInterface $subscription);
}
