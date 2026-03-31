<?php

namespace EssentialEd\Core\Entity\Payment;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table("discount_class_bundle")
 */
class DiscountClassBundle implements DiscountClassBundleInterface
{
    /**
     * @var int
     *
     * @ORM\Column(name="id", type="integer", options={"unsigned"=true})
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
     * @ORM\Column(name="bundle_id", type="integer", options={"unsigned"=true})
     */
    protected $bundleId;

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
    public function getBundleId()
    {
        return $this->bundleId;
    }
}
