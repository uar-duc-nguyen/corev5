<?php

namespace EssentialEd\Core\Entity\Payment;

interface BundleInterface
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
    public function getDescription();

    /**
     * @return string
     */
    public function getTaxCode();
}
