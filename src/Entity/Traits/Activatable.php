<?php

namespace EssentialEd\Core\Entity\Traits;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;

trait Activatable
{

    /**
     * @var int
     *
     * @ORM\Column(name="active", type="boolean", options={"unsigned"=true})
     */
    protected $active;

    /**
     * @return bool
     */
    public function isActive()
    {
        return (bool)$this->active;
    }

    /**
     * @return bool
     */
    public function getActive()
    {
        return (bool)$this->active;
    }

    /**
     * @param  bool  $active
     *
     * @return self
     */
    public function setActive($active)
    {
        Assert::that($active)->notNull()->boolean();

        $this->active = (int)$active;
        return $this;
    }
}