<?php

namespace EssentialEd\Core\Contracts\Service\Notification;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventInterface;
use EssentialEd\Core\Entity\Platform\UserInterface;
use EssentialEd\Core\Exception\CoreV5Exception;
use Doctrine\Common\Collections\ArrayCollection;
use EssentialEd\Core\Repository\Platform\UserRepository;
use EssentialEd\Core\Manager\NotificationEventManager;

interface NotificationHandlerInterface
{

    /**
     * @param int $actorId
     * @param int $entityId
     * @param array $recipients
     * @return NotificationEventInterface
     * @throws CoreV5Exception
     * @throws \Doctrine\DBAL\ConnectionException
     */
    public function create($actorId, $entityId, $recipients);

    /**
     * @param NotificationEventInterface $notificationEvent 
     * @param string $language 
     * @param string $outputFormat 
     * @return string 
     */
    public static function renderNotificationMessageText(NotificationEventInterface $notificationEvent, $language, $outputFormat);

    /**
     * @param int $entityId 
     * @return self 
     */
    public function setEntityId($entityId);

    /** @return int  */
    public function getEntityId();

    /**
     * @param string $dynamicData 
     * @return self 
     */
    public function setDynamicData($dynamicData);

    /** @return string  */
    public function getDynamicData();

    /**
     * @param UserInterface $actor 
     * @return self 
     */
    public function setActor(UserInterface $actor);

    /** @return UserInterface  */
    public function getActor();

    /** @return int  */
    public function getNotificationEventTypeId();

    /**
     * @param int $notificationEventTypeId 
     * @return self 
     */
    public function setNotificationEventyTypeId($notificationEventTypeId);

    /**
     * @param ArrayCollection|UserInterface[] $recipients
     * @return self
     */
    public function setRecipients($recipients);

    /**
     * @return ArrayCollection|UserInterface[]
     */
    public function getRecipients();

    /** @return UserRepository  */
    public function getUserRepository();

    /** 
     * @param string $notificationDynamicData
     * @return self  */
    public function setNotificationDynamicData($notificationDynamicData);

    /** @return NotificationEventManager */
    public function getNotificationEventManager();
}
