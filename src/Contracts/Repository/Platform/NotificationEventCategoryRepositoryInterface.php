<?php

namespace EssentialEd\Core\Contracts\Repository\Platform;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventCategoryInterface;

interface NotificationEventCategoryRepositoryInterface
{
    /**
     * @param int $notificationEventCategoryInterface
     * @return NotificationEventCategoryInterface 
     */
    public function findById($notificationEventCategoryId);
}
