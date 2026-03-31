<?php

namespace EssentialEd\Core\Entity\Platform;

use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventCategoryInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\Timestampable;
use EssentialEd\Core\Entity\Traits\UuidAware;
use Assert\Assert;
use EssentialEd\Core\Repository\Platform\NotificationEventCategoryRepository;

/**
 * @ORM\Table("notification_event_category")
 * @ORM\Entity(repositoryClass=NotificationEventCategoryRepository::class)
 */
class NotificationEventCategory implements NotificationEventCategoryInterface
{
    use IdAware;
    use UuidAware;
    use Timestampable;

    /**
     * @ORM\Column(name="name", type="string")
     * @var string
     */
    protected $name;

    /**
     * @ORM\Column(name="sort_order", type="integer")
     * @var int
     */
    protected $sortOrder;

    /**
     * Get the value of name
     *
     * @return  string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set the value of name
     *
     * @param  string  $name
     *
     * @return  self
     */
    public function setName($name)
    {
        Assert::that($name)->string();
        $this->name = $name;

        return $this;
    }

    /**
     * Get the value of sortOrder
     *
     * @return  int
     */
    public function getSortOrder()
    {
        return $this->sortOrder;
    }

    /**
     * Set the value of sortOrder
     *
     * @param  int  $sortOrder
     *
     * @return  self
     */
    public function setSortOrder($sortOrder)
    {
        Assert::that($sortOrder)->integer();
        $this->sortOrder = $sortOrder;

        return $this;
    }
}
