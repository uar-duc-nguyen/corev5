<?php

namespace EssentialEd\Core\Entity\Payment;

class PaymentSucceededNotification extends PaymentNotification
{
    protected $avaTaxDocumentCode;

    /**
     * @return string
     */
    public function getAvaTaxDocumentCode()
    {
        return $this->avaTaxDocumentCode;
    }

    /**
     * @param string $avaTaxDocumentCode
     * @return self
     */
    public function setAvaTaxDocumentCode($avaTaxDocumentCode)
    {
        $this->avaTaxDocumentCode = $avaTaxDocumentCode;
        return $this;
    }

}
