<?php

namespace EssentialEd\Core\Entity\Platform;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationCountInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use Doctrine\ORM\Mapping as ORM;
use Assert\Assert;
use EssentialEd\Core\Repository\Platform\NotificationCountRepository;

/**
 * @ORM\Table("notification_count")
 * @ORM\Entity(repositoryClass=NotificationCountRepository::class)
 */
class NotificationCount implements NotificationCountInterface
{
    use IdAware;
    /**
     * @ORM\Column(name="user_id", type="integer")
     * @var int
     */
    protected $userId;

    /**
     * @ORM\Column(name="notification_category_id", type="integer")
     * @var int
     */
    protected $notificationCategoryId;

    /**
     * @ORM\Column(name="unread_notifications", type="integer")
     * @var int
     */
    protected $unreadNotifications;

    /**
     * Get the value of userId
     *
     * @return  int
     */
    public function getUserId()
    {
        return $this->userId;
    }

    /**
     * Set the value of userId
     *
     * @param  int  $userId
     *
     * @return  self
     */
    public function setUserId($userId)
    {
        Assert::that($userId)->integer();
        $this->userId = $userId;

        return $this;
    }

    /**
     * Get the value of notificationCategoryId
     *
     * @return  int
     */
    public function getNotificationCategoryId()
    {
        return $this->notificationCategoryId;
    }

    /**
     * Set the value of notificationCategoryId
     *
     * @param  int  $notificationCategoryId
     *
     * @return  self
     */
    public function setNotificationCategoryId($notificationCategoryId)
    {
        Assert::that($notificationCategoryId)->integer();
        $this->notificationCategoryId = $notificationCategoryId;

        return $this;
    }

    /**
     * Get the value of unreadNotifications
     *
     * @return  int
     */
    public function getUnreadNotifications()
    {
        return $this->unreadNotifications;
    }

    /**
     * Set the value of unreadNotifications
     *
     * @param  int  $unreadNotifications
     *
     * @return  self
     */
    public function setUnreadNotifications($unreadNotifications)
    {
        Assert::that($unreadNotifications)->integer();
        $this->unreadNotifications = $unreadNotifications;

        return $this;
    }
}
