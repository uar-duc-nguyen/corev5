<?php

namespace EssentialEd\Core\Entity\Platform;

use Doctrine\Common\Collections\ArrayCollection;
use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventInterface;
use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventTypeInterface;
use EssentialEd\Core\Contracts\Entity\Platform\NotificationInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Repository\Platform\NotificationEventRepository;

use Doctrine\ORM\Mapping as ORM;
/**
 * @ORM\Table("notification_event")
 * @ORM\Entity(repositoryClass=NotificationEventRepository::class)
 */
class NotificationEvent implements NotificationEventInterface
{
    use IdAware;
    /**
     * @ORM\Column(name="notification_event_type_id", type="integer")
     * @var int
     */
    protected $notificationEventTypeId;

    /**
     * @ORM\Column(name="entity_id", type="integer")
     * @var int|null
     */
    protected $entityId;

    /**
     * @ORM\Column(name="actor_user_id", type="integer")
     * @var int|null
     */
    protected $actorUserId;

    /**
     * @ORM\Column(name="actor_full_name", type="string")
     * @var string|null
     */
    protected $actorFullName;

    /**
     * @ORM\Column(name="actor_user_type_id", type="integer")
     * @var int
     */
    protected $actorUserTypeId;

    /**
     * @ORM\Column(name="dynamic_data", type="string")
     * @var string|null
     */
    protected $dynamicData;

    /**
     * @ORM\Column(name="created_at", type="datetime")
     * @var \DateTime
     */
    protected $createdAt;

    /**
     * @var NotificationEventTypeInterface
     * @ORM\ManyToOne(targetEntity="EssentialEd\Core\Entity\Platform\NotificationEventType", inversedBy="notificationEvents")
     * @ORM\JoinColumn(name="notification_event_type_id", referencedColumnName="id")
     */
    protected $notificationEventType;

    /**
     * @var NotificationEvent[] | ArrayCollection
     * @ORM\OneToMany(targetEntity="EssentialEd\Core\Entity\Platform\Notification", mappedBy="notificationEvent")
     */
    protected $notifications;

    public function __construct()
    {
        $this->notifications = new ArrayCollection();
    }

    /**
     * Get the value of notificationEventTypeId
     *
     * @return  int
     */
    public function getNotificationEventTypeId()
    {
        return $this->notificationEventTypeId;
    }

    /**
     * Set the value of notificationEventTypeId
     *
     * @param  int  $notificationEventTypeId
     *
     * @return  self
     */
    public function setNotificationEventTypeId($notificationEventTypeId)
    {
        $this->notificationEventTypeId = $notificationEventTypeId;

        return $this;
    }

    /**
     * Get the value of entityId
     *
     * @return  int|null
     */
    public function getEntityId()
    {
        return $this->entityId;
    }

    /**
     * Set the value of entityId
     *
     * @param  int|null  $entityId
     *
     * @return  self
     */
    public function setEntityId($entityId)
    {
        $this->entityId = $entityId;

        return $this;
    }

    /**
     * Get the value of actorUserId
     *
     * @return  int|null
     */
    public function getActorUserId()
    {
        return $this->actorUserId;
    }

    /**
     * Set the value of actorUserId
     *
     * @param  int|null  $actorUserId
     *
     * @return  self
     */
    public function setActorUserId($actorUserId)
    {
        $this->actorUserId = $actorUserId;

        return $this;
    }

    /**
     * Get the value of actorFullName
     *
     * @return  string|null
     */
    public function getActorFullName()
    {
        return $this->actorFullName;
    }

    /**
     * Set the value of actorFullName
     *
     * @param  string|null  $actorFullName
     *
     * @return  self
     */
    public function setActorFullName($actorFullName)
    {
        $this->actorFullName = $actorFullName;

        return $this;
    }

    /**
     * Get the value of actorUserTypeId
     *
     * @return  int
     */
    public function getActorUserTypeId()
    {
        return $this->actorUserTypeId;
    }

    /**
     * Set the value of actorUserTypeId
     *
     * @param  int  $actorUserTypeId
     *
     * @return  self
     */
    public function setActorUserTypeId($actorUserTypeId)
    {
        $this->actorUserTypeId = $actorUserTypeId;

        return $this;
    }

    /**
     * Get the value of dynamicData
     *
     * @return  string|null
     */
    public function getDynamicData()
    {
        return $this->dynamicData;
    }

    /**
     * Set the value of dynamicData
     *
     * @param  string|null  $dynamicData
     *
     * @return  self
     */
    public function setDynamicData($dynamicData)
    {
        $this->dynamicData = $dynamicData;

        return $this;
    }

    /**
     * Get the value of createdAt
     *
     * @return  \DateTime
     */
    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    /**
     * Set the value of createdAt
     *
     * @param  \DateTime  $createdAt
     *
     * @return  self
     */
    public function setCreatedAt(\DateTime $createdAt)
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    /**
     * Get notifications associated with notification event
     * 
     * @return ArrayCollection|Notification[]
     */
    public function getNotifications()
    {
        return $this->notifications;
    }

    /**
     * Add notification to notification events list
     * 
     * @param NotificationInterface $notification
     */
    public function addNotification(NotificationInterface $notification)
    {
        $this->notifications->add($notification);
    }

    public function toArray()
    {
        return get_object_vars($this);
    }

    /**
     * Get the value of notificationEventType
     *
     * @return  NotificationEventTypeInterface
     */ 
    public function getNotificationEventType()
    {
        return $this->notificationEventType;
    }

    /**
     * Set the value of notificationEventType
     *
     * @param  NotificationEventTypeInterface  $notificationEventType
     *
     * @return  self
     */ 
    public function setNotificationEventType(NotificationEventTypeInterface $notificationEventType)
    {
        $this->notificationEventType = $notificationEventType;

        return $this;
    }
}
