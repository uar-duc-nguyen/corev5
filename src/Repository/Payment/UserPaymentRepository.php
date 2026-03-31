<?php

namespace EssentialEd\Core\Repository\Payment;

use EssentialEd\Core\Entity\Payment\PaymentNotification;
use EssentialEd\Core\Entity\Payment\UserPayment;
use EssentialEd\Core\Entity\Payment\UserSubscription;
use EssentialEd\Core\Repository\EntityRepository;
use EssentialEd\Core\Entity\Payment\UserPaymentInterface;

class UserPaymentRepository extends EntityRepository
{
    /**
     * @param int $userId
     * @return array<UserPaymentInterface>
     */
    public function findByUserId($userId)
    {
        $qb = $this->createQueryBuilder('q');

        $qb
            ->where('q.userId = :userId')
            ->setParameters([
                'userId' => $userId,
            ])
            ->orderBy('q.createdAt', 'DESC');

        return $qb->getQuery()->getResult();
    }

    public function findByUserIdLimitOneYear($userId)
    {
        $qb = $this->createQueryBuilder('q');

        $qb
            ->where('q.userId = :userId')
            ->andWhere('DATE_DIFF(CURRENT_TIME(), q.createdAt) <= :days')
            ->setParameters([
                'userId' => $userId,
                'days' => 365,
            ]);

        return $qb->getQuery()->getResult();
    }
}
