<?php

namespace EssentialEd\Core\Entity\Payment;

use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Payment\BillingAddressInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\Timestampable;
use Gedmo\Mapping\Annotation as Gedmo;
use EssentialEd\Core\Repository\Payment\BillingAddressRepository;

/**
 * @ORM\Table("billing_address")
 * @ORM\Entity(repositoryClass=BillingAddressRepository::class)
 */
class BillingAddress implements BillingAddressInterface
{
    use IdAware;
    use Timestampable;

    /**
     * @var int
     * @ORM\Column(name="user_id", type="integer", options={"unsigned"=true})
     */
    protected $userId;

    /**
     * @var int
     * @ORM\Column(name="state_id", type="integer")
     */
    protected $stateId;

    /**
     * @var string
     * @ORM\Column(name="zipcode", type="string")
     */
    protected $zipCode;

    /**
     * @return int
     */
    public function getUserId()
    {
        return $this->userId;
    }

    /**
     * @param int $id
     *
     * @return $this|BillingAddressInterface
     */
    public function setUserId($id)
    {
        $this->userId = $id;
        return $this;
    }

    /**
     * @return int
     */
    public function getStateId()
    {
        return $this->stateId;
    }

    /**
     * @param int $id
     *
     * @return $this|BillingAddressInterface
     */
    public function setStateId($id)
    {
        $this->stateId = $id;
        return $this;
    }

    /**
     * @return string
     */
    public function getZipCode()
    {
        return $this->zipCode;
    }

    /**
     * @param string $zipcode
     *
     * @return $this|BillingAddressInterface
     */
    public function setZipCode($zipcode)
    {
        $this->zipCode = $zipcode;
        return $this;
    }
}