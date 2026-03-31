<?php

namespace EssentialEd\Core\Validator;

use DateTime;

class LicenseUsageReportValidator extends ReportValidator
{
    public function validateDateTime($dateTime, $format = 'Y-m-d H:i:s'){
        return DateTime::createFromFormat($format, $dateTime) !== false;
    }
}