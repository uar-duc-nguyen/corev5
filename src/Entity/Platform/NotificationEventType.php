<?php

namespace EssentialEd\Core\Entity\Platform;

use Doctrine\ORM\Mapping as ORM;
use Assert\Assert;
use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventTypeInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\Timestampable;
use EssentialEd\Core\Entity\Traits\UuidAware;

/**
 * @ORM\Table("notification_event_type")
 * @ORM\Entity
 * @ORM\Entity(repositoryClass=NotificationEventTypeRepository::class)
 */
class NotificationEventType implements NotificationEventTypeInterface
{
    use IdAware;
    use UuidAware;
    use Timestampable;

    /**
     * @ORM\Column(name="notification_event_category_id", type="integer")
     *
     * @var int
     */
    protected $notificationEventCategoryId;

    /**
     * @ORM\Column(name="logic_class", type="string")
     *
     * @var string
     */
    protected $logicClass;

    /**
     * @ORM\Column(name="can_opt_out", type="boolean")
     *
     * @var boolean
     */
    protected $canOptOut;

    /**
     * Get the value of notificationEventCategoryId
     *
     * @return  int
     */
    public function getNotificationEventCategoryId()
    {
        return $this->notificationEventCategoryId;
    }

    /**
     * Set the value of notificationEventCategoryId
     *
     * @param int $notificationEventCategoryId
     *
     * @return  self
     */
    public function setNotificationEventCategoryId($notificationEventCategoryId)
    {
        Assert::that($notificationEventCategoryId)->integer();
        $this->notificationEventCategoryId = $notificationEventCategoryId;

        return $this;
    }

    /**
     * Get the value of logicClass
     *
     * @return  string
     */
    public function getLogicClass()
    {
        return $this->logicClass;
    }

    /**
     * Set the value of logicClass
     *
     * @param string $logicClass
     *
     * @return  self
     */
    public function setLogicClass($logicClass)
    {
        Assert::that($logicClass)->string();
        $this->logicClass = $logicClass;

        return $this;
    }

    /**
     * Get the value of canOptOut
     *
     * @return  bool
     */
    public function getCanOptOut()
    {
        return $this->canOptOut;
    }

    /**
     * Set the value of canOptOut
     *
     * @param bool $canOptOut
     *
     * @return  self
     */
    public function setCanOptOut($canOptOut)
    {
        Assert::that($canOptOut)->boolean();
        $this->canOptOut = $canOptOut;

        return $this;
    }
}
