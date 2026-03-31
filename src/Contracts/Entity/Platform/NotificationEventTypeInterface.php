<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface NotificationEventTypeInterface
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
     * @return string
     */
    public function getUuid();

    /**
     * @param string $uuid
     * @return self
     */
    public function setUuid($uuid);

    /**
     * @return string
     */
    public function getLogicClass();

    /**
     * @param string $logicClass
     * @return self
     */
    public function setLogicClass($logicClass);

    /**
     * @return int
     */
    public function getNotificationEventCategoryId();

    /**
     * @param  int  $NotificationEventCategoryId
     * @return self
     */
    public function setNotificationEventCategoryId($NotificationEventCategoryId);

    /**
     * @return \DateTime
     */
    public function getCreatedAt();

    /**
     * @param \DateTime $createdAt
     * @return self
     */
    public function setCreatedAt(\DateTime $createdAt = null);

    /**
     * @return \DateTime|null
     * 
     */
    public function getUpdatedAt();

    /**
     * @param \DateTime|null $updatedAt
     * @return self
     */
    public function setUpdatedAt(\DateTime $updatedAt = null);
}
