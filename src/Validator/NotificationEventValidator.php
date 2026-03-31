<?php

namespace EssentialEd\Core\Validator;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventInterface;
use EssentialEd\Core\Entity\Platform\User;
use EssentialEd\Core\Service\Notification\NotificationHandler;

class NotificationEventValidator implements NotificationEventValidatorInterface
{
    /**
     * @param NotificationEventInterface $notificationEvent 
     * @return bool 
     */
    public function validate(NotificationEventInterface $notificationEvent)
    {
        return true;
    }

    public function validateUserType($userType)
    {
        if (in_array($userType, [
            User::USER_TYPE_ID_ADMIN,
            User::USER_TYPE_ID_STUDENT,
            User::USER_TYPE_ID_TEACHER,
            User::USER_TYPE_ID_SCHOOL_ADMIN,
            User::USER_TYPE_ID_DISTRICT_ADMIN,
            User::USER_TYPE_ID_STAFF,
            User::USER_TYPE_ID_SALES,
            User::USER_TYPE_ID_AFFILIATE,
            User::USER_TYPE_ID_CUSTOMER_SUPPORT,
            NotificationHandler::NULL_ACTOR_USER_ID,
        ])) {
            return true;
        }

        return false;
    }
}
