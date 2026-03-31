<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface NotificationEventInterface
{
    /**
     * @return int
     */
    public function getId();

    /**
     * @param  int  $id
     * @return self
     */
    public function setId($id);

    /**
     * @return int
     */
    public function getNotificationEventTypeId();

    /**
     * @param int $notificationEventTypeId
     * @return self
     */
    public function setNotificationEventTypeId($notificationEventTypeId);

    /**
     * @return int
     */
    public function getEntityId();

    /**
     * @param int $entityId
     * @return self
     */
    public function setEntityId($entityId);

    /**
     * @return int
     */
    public function getActorUserId();

    /**
     * @param int $actorUserId
     * @return self
     */
    public function setActorUserId($actorUserId);

    /**
     * @return string
     */
    public function getActorFullName();

    /**
     * @param string $actorFullName
     * @return self
     */
    public function setActorFullName($actorFullName);

    /**
     * @return int
     */
    public function getActorUserTypeId();

    /**
     * @param int $actorUserTypeId
     * @return self
     */
    public function setActorUserTypeId($actorUserTypeId);

    /**
     * @return string
     */
    public function getDynamicData();

    /**
     * @param string $dynamicData
     * @return self
     */
    public function setDynamicData($dynamicData);

    /**
     * @return \DateTime
     */
    public function getCreatedAt();

    /**
     * @param \DateTime $createdAt
     * @return self
     */
    public function setCreatedAt(\DateTime $createdAt);


    /** @return mixed  */
    public function getNotifications();

    /**
     * @param NotificationInterface $notification 
     * @return self
     */
    public function addNotification(NotificationInterface $notification);
}
