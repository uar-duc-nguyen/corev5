<?php

namespace EssentialEd\Core\Entity\Payment;

interface BundlePaymentOptionInterface
{
    /**
     * @return int
     */
    public function getId();

    /**
     * @return string
     */
    public function getBundleUuid();

    /**
     * @return int
     */
    public function getPaymentOptionId();

    /**
     * @return float
     */
    public function getAmount();
}
