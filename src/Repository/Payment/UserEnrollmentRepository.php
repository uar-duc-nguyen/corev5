<?php

namespace EssentialEd\Core\Repository\Payment;

use Doctrine\Common\Collections\Collection;
use EssentialEd\Core\Repository\EntityRepository;
use EssentialEd\Core\Entity\Payment\UserEnrollmentInterface;

class UserEnrollmentRepository extends EntityRepository
{
    /**
     * @param int $userId
     * @return array<UserEnrollmentInterface>
     */
    public function findByUserId($userId)
    {
        $qb = $this->createQueryBuilder('q');

        $qb
            ->where('q.userId = :userId')
            ->setParameters([
                'userId' => $userId,
            ]);

        return $qb->getQuery()->getResult();
    }

    public function findByUserIdAndBundleUUIDs($userId, array $bundleUuids, $includeDeleted = false)
    {
        if ($includeDeleted) {
            $this->getEntityManager()->getFilters()->disable('soft-deleteable');
        }

        $qb = $this->createQueryBuilder('q');

        $qb
            ->where('q.userId = :userId')
            ->andWhere('q.bundleUuid IN (:bundleUUIDs)');

        $qb->setParameters([
            'userId' => $userId,
            'bundleUUIDs' => $bundleUuids,
        ]);

        $result = $qb->getQuery()->getResult();

        if ($includeDeleted) {
            $this->getEntityManager()->getFilters()->enable('soft-deleteable');
        }

        return $result;
    }

    /**
     * @param int $userId
     * @param array $bundleUuids
     * @return Collection
     */
    public function findRecurringByUserIdAndBundleUuids($userId, array $bundleUuids)
    {
        $qb = $this->createQueryBuilder('e');

        $qb
            ->where('e.userId = :userId')
            ->andWhere('e.bundleUuid IN (:bundleUUIDs)')
            ->andWhere('e.isLifetimeAccess = 0')
            ->setParameters([
                'userId' => $userId,
                'bundleUUIDs' => $bundleUuids,
            ]);

        return $qb->getQuery()->getResult();
    }

    public function countRecurringByUserIdAndBundleUuids($userId, array $bundleUuids)
    {
        $qb = $this->createQueryBuilder('e');

        $qb
            ->select('COUNT(e)')
            ->where('e.userId = :userId')
            ->andWhere('e.bundleUuid IN (:bundleUUIDs)')
            ->andWhere('e.isLifetimeAccess = 0')
            ->setParameters([
                'userId' => $userId,
                'bundleUUIDs' => $bundleUuids,
            ]);

        return intval($qb->getQuery()->getSingleScalarResult());
    }

    /**
     * @param int $userId
     * @param array $bundleUuids
     * @return Collection
     */
    public function findLifetimeByUserIdAndBundleUuids($userId, array $bundleUuids)
    {
        $qb = $this->createQueryBuilder('e');

        $qb
            ->where('e.userId = :userId')
            ->andWhere('e.bundleUuid IN (:bundleUUIDs)')
            ->andWhere('e.isLifetimeAccess = 1')
            ->setParameters([
                'userId' => $userId,
                'bundleUUIDs' => $bundleUuids,
            ]);

        return $qb->getQuery()->getResult();
    }

    /**
     * @param int $userId
     * @param array $bundleUuids
     * @return int
     */
    public function countLifetimeByUserIdAndBundleUuids($userId, array $bundleUuids)
    {
        $qb = $this->createQueryBuilder('e');

        $qb
            ->select('COUNT(e)')
            ->where('e.userId = :userId')
            ->andWhere('e.bundleUuid IN (:bundleUUIDs)')
            ->andWhere('e.isLifetimeAccess = 1')
            ->setParameters([
                'userId' => $userId,
                'bundleUUIDs' => $bundleUuids,
            ]);

        return intval($qb->getQuery()->getSingleScalarResult());
    }

    public function deleteByUserIdAndBundleUuids($userId, array $bundleUuids)
    {
        $qb = $this->createQueryBuilder('q');

        $qb
            ->delete('UserEnrollment', 'e')
            ->where('e.userId = :userId')
            ->andWhere('e.bundleUuid IN (:bundleUuids)')
            ->setParameters([
                'userId' => $userId,
                'bundleUuids' => $bundleUuids,
            ]);

        return $qb->getQuery()->execute();
    }

    public function findByUserIdAndBundleUuid($userId, $bundleUuid)
    {
        $qb = $this->createQueryBuilder('q');

        $qb
            ->where('q.userId = :userId')
            ->andWhere('q.bundleUuid = :bundleUuid')
            ->setParameters([
                'userId' => $userId,
                'bundleUuid' => $bundleUuid,
            ]);

        return $qb->getQuery()->getOneOrNullResult();
    }
}
