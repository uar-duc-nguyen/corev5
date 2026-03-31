<?php

namespace EssentialEd\Core\Entity\Payment;

interface DiscountClassInterface
{
    /**
     * @return int
     */
    public function getId();

    /**
     * @return string
     */
    public function getUuid();

    /**
     * @return string
     */
    public function getName();

    /**
     * @return string
     */
    public function getPrefix();
}
