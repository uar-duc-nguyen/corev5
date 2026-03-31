<?php

namespace EssentialEd\Core\Repository\Platform;

use EssentialEd\Core\Contracts\Repository\Platform\NotificationOptOutRepositoryInterface;
use EssentialEd\Core\Repository\EntityRepository;

class NotificationOptOutRepository extends EntityRepository implements NotificationOptOutRepositoryInterface
{

    public function getByUserId($userId, $filters = [])
    {
        $qb = $this->createQueryBuilder('n');
        $qb->select('n')
            ->where('n.userId = :userId')
            ->setParameter('userId', $userId);

        foreach ($filters as $key => $value) {
            $qb->andWhere('n.' . $key . '=' . ' :' . $key)
                ->setParameter($key, $value);
        }
        return $qb->getQuery()->getResult();
    }

    public function getByUserIds($userIds, $filters = [])
    {
        $qb = $this->createQueryBuilder('n');
        $qb->select('n')
            ->where($qb->expr()->in('n.userId', $userIds));

        foreach ($filters as $key => $value) {
            $qb->andWhere('n.' . $key . '=' . ' :' . $key)
                ->setParameter($key, $value);
        }
        return $qb->getQuery()->getResult();
    }
}
