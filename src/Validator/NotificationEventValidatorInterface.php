<?php

namespace EssentialEd\Core\Validator;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventInterface;

interface NotificationEventValidatorInterface
{
    public function validate(NotificationEventInterface $notificationEvent);

    /**
     * @param int $userType 
     * @return bool 
     */
    public function validateUserType($userType);
}
