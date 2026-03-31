<?php

namespace EssentialEd\Core\Entity\Platform;

use Assert\Assert;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\DistrictInterface;
use EssentialEd\Core\Entity\Traits\Activatable;
use EssentialEd\Core\Entity\Traits\IdAware;

/**
 * @ORM\Table("district")
 * @ORM\Entity
 */
class District implements DistrictInterface
{
    use IdAware;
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
     * @var School[] | ArrayCollection
     * @ORM\OneToMany(targetEntity="EssentialEd\Core\Entity\Platform\School", mappedBy="district")
     */
    protected $schools;

    /**
     *
     */
    public function __construct()
    {
        $this->schools = new ArrayCollection();
    }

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
     * @return ArrayCollection|School[]
     */
    public function getSchools()
    {
        return $this->schools;
    }
}