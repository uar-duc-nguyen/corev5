<?php

namespace EssentialEd\Core\Contracts\Repository\Platform;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationCountInterface;

interface NotificationCountRepositoryInterface
{
    /**
     * @param int $userId 
     * @param int $notificationCategoryId 
     * @return NotificationCountInterface 
     */
    public function getByUserAndNotificationCategory($userId, $notificationCategoryId);
}
