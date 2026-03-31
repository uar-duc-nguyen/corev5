<?php

namespace EssentialEd\Core\Service\Notification;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventInterface;
use EssentialEd\Core\Contracts\Service\Notification\NotificationHandlerInterface;
use EssentialEd\Core\Service\Notification\NotificationHandler;

class EssaySubmittedForGradingNotificationHandler extends NotificationHandler implements NotificationHandlerInterface{

    protected $notificationEventTypeId = 6;

    protected $notificationEventCategoryId = 2;

    public function create($actorId, $entityId, $recipients)
    {
        return parent::create($actorId, $entityId, $recipients);
    }
    
    public static function renderNotificationMessageText(NotificationEventInterface $notificationEvent, $language, $outputFormat)
    {
        $actor = self::renderActorNameAndTitle($notificationEvent, $language, $outputFormat);
        $message = sprintf("%s has submitted an essay for your grading",  $outputFormat === self::OUTPUT_FORMAT_HTML ? "<strong>".$actor."</strong>" : $actor);
        return $message;
    }

    public static function getViewUrl(NotificationEventInterface $notificationEvent)
    {
        return "/lms/essay/".$notificationEvent->getEntityId();
    }
}
