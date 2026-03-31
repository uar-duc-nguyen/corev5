<?php

namespace EssentialEd\Core\Service\Notification;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventInterface;
use EssentialEd\Core\Contracts\Service\Notification\NotificationHandlerInterface;
use Exception;

class AnnouncementReceivedNotificationHandler extends NotificationHandler implements NotificationHandlerInterface{
    
        protected $notificationEventTypeId = 5;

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
            $message = sprintf("%s has sent you a new announcement", $outputFormat === self::OUTPUT_FORMAT_HTML ? "<strong>Essentialed</strong>" : "Essentialed");
            return $message;
        }



        public static function getViewUrl(NotificationEventInterface $notificationEvent)
        {
            return "/lms/notifications";
        }
}
