<?php

namespace EssentialEd\Core\Repository\Platform;

use EssentialEd\Core\Repository\EntityRepository;

/** @package EssentialEd\Core\Repository\Platform */
class NotificationEventTypeRepository extends EntityRepository
{
    /**
     * @param bool $canOptOut
     * @return float|int|mixed|string
     */
    public function getByCanOptOut($canOptOut = true)
    {
        $qb = $this->createQueryBuilder('n');
        $qb->select('n')
            ->where('n.canOptOut = :canOptOut')
            ->setParameter('canOptOut', $canOptOut);

        return $qb->getQuery()->getResult();
    }
}
