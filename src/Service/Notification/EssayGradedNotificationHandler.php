<?php

namespace EssentialEd\Core\Service\Notification;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventInterface;
use EssentialEd\Core\Contracts\Service\Notification\NotificationHandlerInterface;
use Exception;

class EssayGradedNotificationHandler extends NotificationHandler implements NotificationHandlerInterface{
    
        protected $notificationEventTypeId = 7;

        protected $notificationEventCategoryId = 2;
    
        public function create($actorId, $entityId, $recipients)
        {
            $student = $this->getUserRepository()->findByContentSessionProgressItemId($entityId);
            $this->setDynamicData(json_encode([
                "student_name" => $student->getFullName(),
            ]));
            return parent::create($actorId, $entityId, $recipients);
        }
        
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
            $notificationEventDynamicData = json_decode($notificationEvent->getDynamicData(), true);
            $message = sprintf("%s graded a student essay for %s", $actor, $outputFormat === self::OUTPUT_FORMAT_HTML ? "<strong>".htmlentities($notificationEventDynamicData["student_name"])."</strong>" : htmlentities($notificationEventDynamicData["student_name"]));
            return $message;
        }
        
        public static function getViewUrl(NotificationEventInterface $notificationEvent)
        {
            return "/lms/essay/".$notificationEvent->getEntityId();
        }
}
