<?php

namespace EssentialEd\Core\Entity\Payment;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table("bundle")
 $ @ORM\Entity
 */
class Bundle implements BundleInterface
{
    /**
     * @var int
     * @ORM\Id
     * @ORM\Column(name="id", type="integer", options={"unsigned"=true})
     */
    protected $id;

    /**
     * @var string
     *
     * @ORM\Column(name="uuid", type="string")
     */
    protected $uuid;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string")
     */
    protected $name;

    /**
     * @var string
     *
     * @ORM\Column(name="description", type="string")
     */
    protected $description;

    /**
     * @var string
     *
     * @ORM\Column(name="tax_code", type="string")
     */
    protected $taxCode;

    /**
     * @ORM\OneToMany(targetEntity="BundlePaymentOption", mappedBy="bundle")
     */
    protected $bundlePaymentOptions;

    /**
     * @ORM\ManyToMany(targetEntity="DiscountClass", inversedBy="bundles")
     * @ORM\JoinTable(name="discount_class_bundle")
     */
    protected $discountClasses;

    /**
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @return string
     */
    public function getUuid()
    {
        return $this->uuid;
    }

    /**
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * @return string
     */
    public function getTaxCode()
    {
        return $this->taxCode;
    }
}
