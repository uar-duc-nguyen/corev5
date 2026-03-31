<?php

namespace EssentialEd\Core\Validator;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationInterface;

class NotificationValidator implements NotificationValidatorInterface
{
    /**
     * @param NotificationEventInterface $notificationEvent 
     * @return bool 
     */
    public function validate(NotificationInterface $notification)
    {
        return true;
    }
}
