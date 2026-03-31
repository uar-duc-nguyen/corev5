<?php

namespace EssentialEd\Core\Exception;

class CoreV5UnknownPaymentException extends \Exception
{
    public function __construct($message = "", $code = 0, $previous = null)
    {
        parent::__construct($message, $code, $previous);
        if (empty($message)) {
            $this->message = 'Unknown payment webhook received.';
        }
    }
}