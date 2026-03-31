<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface NotificationCountInterface{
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
    public function getUserId();

    /**
     * @param int $userId
     * @return self
     */
    public function setUserId($userId);

    /**
     * @return int
     */
    public function getNotificationCategoryId();

    /**
     * @param int $notificationCategoryId
     * @return self
     */
    public function setNotificationCategoryId($notificationCategoryId);

    /**
     * @return int
     */
    public function getUnreadNotifications();

    /**
     * @param int $unreadNotifications
     * @return self
     */
    public function setUnreadNotifications($unreadNotifications);
}