<?php

namespace EssentialEd\Core\Entity\Payment;

interface DiscountClassBundleInterface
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
    public function getBundleId();
}
