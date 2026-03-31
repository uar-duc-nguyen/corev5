<?php

namespace EssentialEd\Core\Entity\Payment;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table("discount_class_bundle_payment_option")
 $ @ORM\Entity
 */
class DiscountClassBundlePaymentOption implements DiscountClassBundlePaymentOptionInterface
{
    /**
     * @var int
     *
     * @ORM\Column(name="id", type="integer", options={"unsigned"=true})
     * @ORM\Id
     */
    protected $id;

    /**
     * @var int
     *
     * @ORM\Column(name="discount_class_id", type="integer", options={"unsigned"=true})
     */
    protected $discountClassId;

    /**
     * @var int
     *
     * @ORM\Column(name="bundle_payment_option_id", type="integer", options={"unsigned"=true})
     */
    protected $bundlePaymentOptionId;

    /**
     * @var float
     *
     * @ORM\Column(name="discounted_amount", type="decimal", precision=10, scale=2, options={"unsigned"=true})
     */
    protected $discountedAmount;

    /**
     * @var DiscountClassInterface|null
     * @ORM\ManyToOne(targetEntity=DiscountClass::class, cascade={"persist"})
     * @ORM\JoinColumn(name="discount_class_id")
     */
    protected $discountClass;

    /**
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @return int
     */
    public function getDiscountClassId()
    {
        return $this->discountClassId;
    }

    /**
     * @return int
     */
    public function getBundlePaymentOptionId()
    {
        return $this->bundlePaymentOptionId;
    }

    /**
     * @return float
     */
    public function getDiscountedAmount()
    {
        return $this->discountedAmount;
    }
}
