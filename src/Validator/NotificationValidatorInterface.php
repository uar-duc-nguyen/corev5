<?php

namespace EssentialEd\Core\Validator;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationInterface;

interface NotificationValidatorInterface
{
    public function validate(NotificationInterface $notification);
}
