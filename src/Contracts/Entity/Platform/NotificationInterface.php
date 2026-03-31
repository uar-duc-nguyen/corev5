<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

use EssentialEd\Core\Entity\Platform\UserInterface;

interface NotificationInterface{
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
    public function getNotificationEventId();

    /**
     * @param int $notificationEventId
     * @return self
     */
    public function setNotificationEventId($notificationEventId);

    /**
     * @return int
     */
    public function getUserId();

    /**
     * @param int $userId
     * @return self
     */
    public function setUserId($userId);

    /**
     * @return boolean
     */
    public function getIsRead();

    /**
     * @param boolean $isRead
     * @return self
     */
    public function setIsRead($isRead);

    /**
     * @return string
     */
    public function getSortMessage();

    /**
     * @param string $sortMessage
     * @return self
     */
    public function setSortMessage($sortMessage);

    /**
     * @return int
     */
    public function getSortNotificationCategory();

    /**
     * @param int $sortNotificationCategory
     * @return self
     */
    public function setSortNotificationCategory($sortNotificationCategory);

    /**
     * @return int
     */
    public function getSortLabel();

    /**
     * @param int $sortLabel
     * @return self
     */
    public function setSortLabel($sortLabel);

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

    /**
     * @return \DateTime|null
     * 
     */
    public function getUpdatedAt();

    /**
     * @param \DateTime|null $updatedAt
     * @return self
     */
    public function setUpdatedAt(\DateTime $updatedAt);

    /**
     * @return NotificationEventInterface|null
     */
    public function getNotificationEvent();

    
    /**
     * @param NotificationEventInterface $notificationEvent 
     * @return self 
     */
    public function setNotificationEvent(NotificationEventInterface $notificationEvent);

    /** @return UserInterface  */
    public function getUser();

    /**
     * @param UserInterface $user 
     * @return self 
     */
    public function setUser(UserInterface $user);
}
