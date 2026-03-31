<?php

namespace EssentialEd\Core\Entity\Payment;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table("bundle_payment_option")
 $ @ORM\Entity
 */
class BundlePaymentOption implements BundlePaymentOptionInterface
{
    /**
     * @var int
     * @ORM\Id
     * @ORM\Column(name="id", type="integer", options={"unsigned"=true})
     */
    protected $id;

    /**
     * @var int
     *
     * @ORM\Column(name="bundle_id", type="integer", options={"unsigned"=true})
     */
    protected $bundleId;

    /**
     * @var int
     *
     * @ORM\Column(name="payment_option_id", type="integer", options={"unsigned"=true})
     */
    protected $paymentOptionId;

    /**
     * @var float
     *
     * @ORM\Column(name="amount", type="decimal", precision=10, scale=2, options={"unsigned"=true})
     */
    protected $amount;

    /**
     * @ORM\ManyToOne(targetEntity="Bundle", inversedBy="bundlePaymentOptions")
     * @ORM\JoinColumn(name="bundle_id", referencedColumnName="id")
     */
    protected $bundle;

    /**
     * @ORM\ManyToMany(targetEntity="DiscountClass", mappedBy="bundlePaymentOptions")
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
    public function getBundleUuid()
    {
        return $this->bundleUuid;
    }

    /**
     * @return int
     */
    public function getPaymentOptionId()
    {
        return $this->paymentOptionId;
    }

    /**
     * @return float
     */
    public function getAmount()
    {
        return $this->amount;
    }
}
