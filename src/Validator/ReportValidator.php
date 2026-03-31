<?php

namespace EssentialEd\Core\Validator;

class ReportValidator implements ReportValidatorInterface
{
    public function validate($startDate, $endDate)
    {
        if (!empty($startDate) && !preg_match('/^\d{4}-[0-2]\d-\d{2}$/', $startDate)) {
            return false;
        }

        if (!empty($endDate) && !preg_match('/^\d{4}-[0-2]\d-\d{2}$/', $endDate)) {
            return false;
        }

        return true;
    }
}