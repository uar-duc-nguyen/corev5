<?php

namespace EssentialEd\Core\Entity\Payment;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\Timestampable;
use EssentialEd\Core\Entity\Traits\UuidAware;
use EssentialEd\Core\Repository\Payment\BundlePaymentOptionRepository;

/**
 * @ORM\Table("discount_class")
 $ @ORM\Entity
 */
class DiscountClass implements DiscountClassInterface
{
    use IdAware;
    use UuidAware;
    use Timestampable;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string")
     */
    protected $name;

    /**
     * @var string
     *
     * @ORM\Column(name="prefix", type="string")
     */
    protected $prefix;

    /**
     * @ORM\ManyToMany(targetEntity="Bundle", mappedBy="discountClasses")
     */
    protected $bundles;

    /**
     * @ORM\ManyToMany(targetEntity="BundlePaymentOption")
     * @ORM\JoinTable(name="discount_class_bundle_payment_option",
     *      joinColumns={@ORM\JoinColumn(name="discount_class_id", referencedColumnName="id")},
     *      inverseJoinColumns={@ORM\JoinColumn(name="bundle_payment_option_id", referencedColumnName="id")})
     */
    protected $bundlePaymentOptions;

    /**
     * @ORM\OneToOne(targetEntity=DiscountClassBundlePaymentOption::class, mappedBy="discountClass")
     */
    protected $discountClassBundlePaymentOption;

    /**
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * @param $name
     *
     * @return $this
     */
    public function setName($name)
    {
        Assert::that($name)->string();

        $this->name = $name;

        return $this;
    }

    /**
     * @return string
     */
    public function getPrefix()
    {
        return $this->prefix;
    }

    /**
     * @param $prefix
     *
     * @return $this
     */
    public function setPrefix($prefix)
    {
        Assert::that($prefix)->string();

        $this->prefix = $prefix;

        return $this;
    }
}
