<?php

namespace EssentialEd\Core\Entity\Platform;

use Doctrine\ORM\Mapping as ORM;
use Assert\Assert;
use EssentialEd\Core\Contracts\Entity\Platform\NotificationOptOutInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\Timestampable;

/**
 * @ORM\Table("notification_opt_out")
 * @ORM\Entity(repositoryClass=NotificationOpyOutRepository::class)
 */
class NotificationOptOut implements NotificationOptOutInterface
{
    use IdAware;
    use Timestampable;

    /**
     * @var integer
     * @ORM\Column(name="user_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    protected $userId;

    /**
     * @var integer
     * @ORM\Column(name="notification_event_type_id", type="integer", nullable=false)
     */
    protected $notificationEventTypeId;

    /**
     * @return integer
     */
    public function getUserId()
    {
        return $this->userId;
    }

    /**
     * @param string $userId
     *
     * @return self
     */
    public function setUserId($userId)
    {
        Assert::that($userId)->notNull()->integer();

        $this->userId = $userId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getNotificationEventTypeId()
    {
        return $this->notificationEventTypeId;
    }

    /**
     * @param string $userId
     *
     * @return self
     */
    public function setNotificationEventTypeId($notificationEventTypeId)
    {
        Assert::that($notificationEventTypeId)->notNull()->integer();

        $this->notificationEventTypeId = $notificationEventTypeId;
        return $this;
    }
}