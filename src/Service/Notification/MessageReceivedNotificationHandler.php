<?php

namespace EssentialEd\Core\Service\Notification;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventInterface;
use EssentialEd\Core\Contracts\Service\Notification\NotificationHandlerInterface;
use Exception;

class MessageReceivedNotificationHandler extends NotificationHandler implements NotificationHandlerInterface{
    protected $notificationEventTypeId = 1;

    protected $notificationEventCategoryId = 1;
    
    /**
     * @param NotificationEventInterface $notificationEvent 
     * @param string $language 
     * @param string $outputFormat 
     * @return string 
     * @throws Exception 
     */
    public static function renderNotificationMessageText(NotificationEventInterface $notificationEvent, $language, $outputFormat)
    {
        $actor = self::renderActorNameAndTitle($notificationEvent, $language, $outputFormat);
        $message = sprintf("%s has sent you a message", $outputFormat === self::OUTPUT_FORMAT_HTML ? "<strong>".$actor."</strong>" : $actor);
        return $message;
    }


    public static function getViewUrl(NotificationEventInterface $notificationEvent)
    {
        return "/lms/admin/messages";
    }
}
