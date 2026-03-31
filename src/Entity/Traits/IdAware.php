<?php

namespace EssentialEd\Core\Entity\Traits;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;

trait IdAware
{
    /**
     * @var int
     *
     * @ORM\Id
     * @ORM\Column(name="id", type="integer", options={"unsigned"=true})
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;

    /**
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param int $id
     * @return self
     */
    public function setId($id)
    {
        Assert::that($id)->integer()->greaterThan(0);

        $this->id = $id;
        return $this;
    }
}
