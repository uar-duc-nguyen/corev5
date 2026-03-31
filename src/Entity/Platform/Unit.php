<?php

namespace EssentialEd\Core\Entity\Platform;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\Softdeleteable;
use EssentialEd\Core\Entity\Traits\UuidAware;
use EssentialEd\Core\Contracts\Entity\Platform\UnitInterface;

/**
 * @ORM\Table("unit")
 * @ORM\Entity(repositoryClass=UnitRepository::class)
 */
class Unit implements UnitInterface
{
    use IdAware;
    use UuidAware;
    use Softdeleteable;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string")
     */
    protected $name;

    /**
     * @var boolean
     *
     * @ORM\Column(name="deleted", type="boolean")
     */
    protected $deleted;

    /**
     * @var string
     *
     * @ORM\Column(name="description", type="string")
     */
    protected $description;

    /**
     * @var string
     *
     * @ORM\Column(name="icon", type="string")
     */
    protected $icon;

    /**
     * @var boolean
     *
     * @ORM\Column(name="virtual_tutor", type="boolean")
     */
    protected $virtualTutor;

    /**
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * @param  string  $name
     *
     * @return self
     */
    public function setName($name)
    {
        Assert::that($name)->notNull()->string();

        $this->name = $name;
        return $this;
    }

    /**
     * @return boolean
     */
    public function isDeleted()
    {
        return $this->deleted;
    }

    /**
     * @param  boolean  $deleted
     *
     * @return self
     */
    public function setDeleted($deleted)
    {
        $this->deleted = $deleted;
        return $this;
    }    

    /**
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * @param  string  $description
     *
     * @return self
     */
    public function setDescription($description)
    {
        Assert::that($description)->notNull()->string();

        $this->description = $description;
        return $this;
    }

    /**
     * @return string
     */
    public function getIcon()
    {
        return $this->icon;
    }

    /**
     * @param  string  $icon
     *
     * @return self
     */
    public function setIcon($icon)
    {
        Assert::that($icon)->notNull()->string();

        $this->icon = $icon;
        return $this;
    }

    /**
     * @return boolean
     */
    public function isVirtualTutor()
    {
        return $this->virtualTutor;
    }

    /**
     * @param  boolean  $virtualTutor
     *
     * @return self
     */
    public function setVirtualTutor($virtualTutor)
    {
        $this->virtualTutor = $virtualTutor;
        return $this;
    }
}
