<?php

namespace EssentialEd\Core\Entity\Platform;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\DistrictInterface;
use EssentialEd\Core\Contracts\Entity\Platform\ProductInterface;
use EssentialEd\Core\Contracts\Entity\Platform\SchoolInterface;
use EssentialEd\Core\Entity\Traits\Activatable;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\UuidAware;
use EssentialEd\Core\Repository\Platform\SchoolRepository;

/**
 * Class School
 * @package EssentialEd\Core\Entity\Platform
 *
 * @ORM\Table("school")
 * @ORM\Entity(repositoryClass=SchoolRepository::class)
 */
class School implements SchoolInterface
{
    use IdAware;
    use UuidAware;
    use Activatable;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string")
     */
    protected $name;

    /**
     * @var string
     *
     * @ORM\Column(name="domain", type="string")
     */
    protected $domain;

    /**
     * @var string
     *
     * @ORM\Column(name="subdomain", type="string")
     */
    protected $subdomain;

    /**
     * @var int
     *
     * @ORM\Column(name="default_product_id", type="integer")
     */
    protected $defaultProductId;

    /**
     * @var ProductInterface
     * @ORM\ManyToOne(targetEntity="EssentialEd\Core\Entity\Platform\Product")
     * @ORM\JoinColumn(name="default_product_id", referencedColumnName="id")
     */
    protected $defaultProduct;

    /**
     * @var DistrictInterface
     * @ORM\ManyToOne(targetEntity="EssentialEd\Core\Entity\Platform\District", inversedBy="schools")
     * @ORM\JoinColumn(name="district_id", referencedColumnName="id")
     */
    protected $district;

    /**
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * @param  string  $name
     * @return self
     */
    public function setName($name)
    {
        Assert::that($name)->notNull()->string();

        $this->name = $name;
        return $this;
    }

    /**
     * @return string
     */
    public function getDomain()
    {
        return $this->domain;
    }

    /**
     * @param  string  $domain
     * @return self
     */
    public function setDomain($domain)
    {
        Assert::that($domain)->notNull()->string();

        $this->domain = $domain;
        return $this;
    }

    /**
     * @return string
     */
    public function getSubdomain()
    {
        return $this->subdomain;
    }

    /**
     * @param  string  $subdomain
     * @return self
     */
    public function setSubdomain($subdomain)
    {
        Assert::that($subdomain)->notNull()->string();

        $this->subdomain = $subdomain;
        return $this;
    }

    /**
     * @return int
     */
    public function getDefaultProductId()
    {
        return $this->defaultProductId;
    }

    /**
     * @param  int  $productId
     * @return self
     */
    public function setDefaultProductId($productId)
    {
        $this->defaultProductId = $productId;
        return $this;
    }

    /**
     * @return ProductInterface|null
     */
    public function getDefaultProduct()
    {
        return $this->defaultProduct;
    }

    /**
     * @return DistrictInterface
     */
    public function getDistrict()
    {
        return $this->district;
    }

}