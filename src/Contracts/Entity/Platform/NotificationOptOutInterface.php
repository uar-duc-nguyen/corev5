<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface NotificationOptOutInterface
{
    /**
     * @return int
     */
    public function getId();

    /**
     * @param  int  $id
     *
     * @return self
     */
    public function setId($id);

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
     * @return int
     */
    public function getNotificationEventTypeId();

    /**
     * @param int $notificationEventId
     * @return self
     */
    public function setNotificationEventTypeId($notificationEventTypeId);

    /**
     * @return \DateTime|null
     */
    public function getCreatedAt();

    /**
     * @param  \DateTime  $createdAt
     *
     * @return self
     */
    public function setCreatedAt(\DateTime $createdAt);

    /**
     * @return \DateTime|null
     */
    public function getUpdatedAt();

    /**
     * @param  \DateTime  $updatedAt
     *
     * @return self
     */
    public function setUpdatedAt(\DateTime $updatedAt);
}