<?php

namespace EssentialEd\Core\Entity\Platform;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\NotificationInterface;
use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventInterface;
use EssentialEd\Core\Entity\Platform\UserInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\Timestampable;
use EssentialEd\Core\Repository\Platform\NotificationRepository;

/**
 * @ORM\Table("notification")
 * @ORM\Entity(repositoryClass=NotificationRepository::class)
 */
class Notification implements NotificationInterface
{
    use IdAware;
    use Timestampable;

    const IS_READ_PARAM = 'isRead';
    const SORT_NOTIFICATION_CATEGORY_ID_PARAM = 'sortNotificationCategory';
    const NOTIFICATION_TYPE_ESSAY = 2;
    const NOTIFICATION_TYPE_ACTIVITY = 1;

    /**
     * @ORM\Column(name="notification_event_id", type="integer")
     * @var int
     */
    protected $notificationEventId;

    /**
     * @ORM\Column(name="user_id", type="integer")
     * @var int
     */
    protected $userId;

    /**
     * @ORM\Column(name="is_read", type="boolean")
     * @var boolean
     */
    protected $isRead;

    /**
     * @ORM\Column(name="dynamic_data", type="string")
     * @var string
     */
    protected $dynamicData;

    /**
     * @ORM\Column(name="sort_notification_category", type="integer")
     * @var int
     */
    protected $sortNotificationCategory;

    /**
     * @ORM\Column(name="sort_label", type="integer")
     * @var int
     */
    protected $sortLabel;

    /**
     * @ORM\Column(name="sort_message", type="string")
     * @var string
     */
    protected $sortMessage;

    /**
     * @var NotificationEventInterface
     * @ORM\ManyToOne(targetEntity="EssentialEd\Core\Entity\Platform\NotificationEvent", inversedBy="notifications")
     * @ORM\JoinColumn(name="notification_event_id", referencedColumnName="id")
     */
    protected $notificationEvent;

    /**
     * @var UserInterface
     * @ORM\ManyToOne(targetEntity="EssentialEd\Core\Entity\Platform\User", inversedBy="notifications")
     * @ORM\JoinColumn(name="user_id", referencedColumnName="id")
     */
    protected $user;


    /** @return NotificationEventInterface|null  */
    public function getNotificationEvent()
    {
        return $this->notificationEvent;
    }

    /**
     *
     * @param NotificationEventInterace $notificationEvent
     * @return self
     */
    public function setNotificationEvent(NotificationEventInterface $notificationEvent)
    {
        $this->notificationEvent = $notificationEvent;
        return $this;
    }


    public function getUser()
    {
        return $this->user;
    }


    /**
     * @param UserInterface $user 
     * @return NotificationInterface 
     */
    public function setUser(UserInterface $user)
    {
        $this->user = $user;
        return $this;
    }

    /** @return int  */
    public function getNotificationEventId()
    {
        return $this->notificationEventId;
    }

    /**
     * @param int $notificationEventId 
     * @return NotificationInterface 
     */
    public function setNotificationEventId($notificationEventId)
    {
        Assert::that($notificationEventId)->integer();

        $this->notificationEventId = $notificationEventId;
        return $this;
    }

    /** @return int  */
    public function getUserId()
    {
        return $this->userId;
    }

    /**
     * @param int $userId 
     * @return NotificationInterface 
     */
    public function setUserId($userId)
    {
        Assert::that($userId)->integer();

        $this->userId = $userId;
        return $this;
    }

    /** @return bool  */
    public function getIsRead()
    {
        return $this->isRead;
    }

    /**
     * @param bool $isRead 
     * @return NotificationInterface 
     */
    public function setIsRead($isRead)
    {
        Assert::that($isRead)->boolean();

        $this->isRead = $isRead;
        return $this;
    }

    /**
     * Get the value of sortMessage
     *
     * @return  string
     */
    public function getSortMessage()
    {
        return $this->sortMessage;
    }

    /**
     * Set the value of sortMessage
     *
     * @param  string  $sortMessage
     *
     * @return  NotificationInterface
     */
    public function setSortMessage($sortMessage)
    {
        Assert::that($sortMessage)->string();

        $this->sortMessage = $sortMessage;
        return $this;
    }

    /**
     * Get the value of sortLabel
     *
     * @return  int
     */
    public function getSortLabel()
    {
        return $this->sortLabel;
    }

    /**
     * Set the value of sortLabel
     *
     * @param  int  $sortLabel
     *
     * @return  self
     */
    public function setSortLabel($sortLabel)
    {
        Assert::that($sortLabel)->integer();
        $this->sortLabel = $sortLabel;

        return $this;
    }

    /**
     * Get the value of sortNotificationCategory
     *
     * @return  int
     */
    public function getSortNotificationCategory()
    {
        return $this->sortNotificationCategory;
    }

    /**
     * Set the value of sortNotificationCategory
     *
     * @param  int  $sortNotificationCategory
     *
     * @return  self
     */
    public function setSortNotificationCategory($sortNotificationCategory)
    {
        Assert::that($sortNotificationCategory)->integer();
        $this->sortNotificationCategory = $sortNotificationCategory;

        return $this;
    }

    /**
     * Get the value of dynamicData
     *
     * @return  string
     */
    public function getDynamicData()
    {
        return $this->dynamicData;
    }

    /**
     * Set the value of dynamicData
     *
     * @param  string  $dynamicData
     *
     * @return  self
     */
    public function setDynamicData($dynamicData)
    {
        Assert::thatNullOr($dynamicData)->string();
        $this->dynamicData = $dynamicData;

        return $this;
    }
}
