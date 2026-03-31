<?php

namespace EssentialEd\Core\Validator;

use EssentialEd\Core\Entity\Payment\UserPaymentInterface;

interface ReportValidatorInterface
{
    public function validate($startDate, $endDate);
}
