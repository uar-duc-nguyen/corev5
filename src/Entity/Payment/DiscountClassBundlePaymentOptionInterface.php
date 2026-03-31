<?php

namespace EssentialEd\Core\Entity\Payment;

interface DiscountClassBundlePaymentOptionInterface
{
    /**
     * @return int
     */
    public function getId();

    /**
     * @return int
     */
    public function getDiscountClassId();

    /**
     * @return int
     */
    public function getBundlePaymentOptionId();

    /**
     * @return float
     */
    public function getDiscountedAmount();
}
