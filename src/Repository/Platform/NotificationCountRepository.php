<?php

namespace EssentialEd\Core\Repository\Platform;

use EssentialEd\Core\Repository\EntityRepository;
use EssentialEd\Core\Contracts\Repository\Platform\NotificationCountRepositoryInterface;
use EssentialEd\Core\Entity\Platform\NotificationCount;

/** @package EssentialEd\Core\Repository\Platform */
class NotificationCountRepository extends EntityRepository implements NotificationCountRepositoryInterface
{

    public function getByUserAndNotificationCategory($userId, $notificationCategoryId)
    {
        $queryBuilder = $this->getEntityManager()->createQueryBuilder();
        $queryBuilder->select('nc')
            ->from(NotificationCount::class, 'nc')
            ->where($queryBuilder->expr()->eq('nc.user_id', $userId))
            ->andWhere($queryBuilder->expr()->eq('nc.notification_category_id', $notificationCategoryId));

        return $queryBuilder->getQuery()->getSingleResult();
    }
}
