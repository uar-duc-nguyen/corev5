<?php 

namespace EssentialEd\Core\Service\Notification;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventInterface;
use EssentialEd\Core\Contracts\Service\Notification\NotificationHandlerInterface;

class EssayNotGradedNotificationHandler extends NotificationHandler implements NotificationHandlerInterface{
    protected $notificationEventTypeId = 8;

    protected $notificationEventCategoryId = 2;
    
    public static function renderNotificationMessageText(NotificationEventInterface $notificationEvent, $language, $outputFormat)
    {
        $actor = self::renderActorNameAndTitle($notificationEvent, $language, $outputFormat);
        $message = sprintf("%s submitted an essay for your grading more than 7 days ago",  $outputFormat === self::OUTPUT_FORMAT_HTML ? "<strong>".$actor."</strong>" : $actor);
        return $message;
    }

    public static function getViewUrl(NotificationEventInterface $notificationEvent)
    {
        return "/lms/essay/".$notificationEvent->getEntityId();
    }
}
