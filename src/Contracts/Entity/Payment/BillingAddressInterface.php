<?php

namespace EssentialEd\Core\Contracts\Entity\Payment;

interface BillingAddressInterface
{

    /**
     * @return int
     */
    public function getId();

    /**
     * @param  int  $id
     *
     * @return self
     */
    public function setId($id);

    /**
     * @return int
     */
    public function getUserId();

    /**
     * @param int $id
     *
     * @return self
     */
    public function setUserId($id);

    /**
     * @return int
     */
    public function getStateId();

    /**
     * @param int $id
     *
     * @return self
     */
    public function setStateId($id);

    /**
     * @return string
     */
    public function getZipCode();

    /**
     * @param string $zipcode
     *
     * @return self
     */
    public function setZipCode($zipcode);

    /**
     * @return \DateTime|null
     */
    public function getCreatedAt();

    /**
     * @param  \DateTime  $createdAt
     *
     * @return self
     */
    public function setCreatedAt(\DateTime $createdAt);

    /**
     * @return \DateTime|null
     */
    public function getUpdatedAt();

    /**
     * @param  \DateTime  $updatedAt
     *
     * @return self
     */
    public function setUpdatedAt(\DateTime $updatedAt);
}