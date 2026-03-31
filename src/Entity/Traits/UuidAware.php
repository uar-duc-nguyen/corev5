<?php

namespace EssentialEd\Core\Entity\Traits;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;

trait UuidAware
{
    /**
     * @var string
     *
     * @ORM\Column(name="uuid", type="string")
     */
    protected $uuid;

    /**
     * @return string
     */
    public function getUuid()
    {
        return $this->uuid;
    }

    /**
     * @param  string  $uuid
     *
     * @return self
     */
    public function setUuid($uuid)
    {
        Assert::that($uuid)->uuid();
        Assert::that($this->getUuid())->eq(null, 'User UUID already set');

        $this->uuid = $uuid;
        return $this;
    }
}