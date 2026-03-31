<?php

namespace EssentialEd\Core\Repository\Payment;

use EssentialEd\Core\Repository\EntityRepository;
use EssentialEd\Core\Entity\Payment\UserSubscriptionInterface;
use EssentialEd\Core\Entity\Payment\UserSubscription;

class UserSubscriptionRepository extends EntityRepository
{
    /**
     * @param int $userId
     * @return array<UserSubscriptionInterface>
     */
    public function findByUserId($userId)
    {
        $qb = $this->createQueryBuilder('q');

        $qb
            ->where('q.userId = :userId')
            ->setParameters([
                'userId' => $userId,
            ])
        ;

        return $qb->getQuery()->getResult();
    }

    public function findUpCommingRenewal($numDaysBeforeRenewal, $gatewayType)
    {
        $qb = $this->createQueryBuilder('q');

        $qb
            ->where('DATE_DIFF(q.expiresAt, CURRENT_TIME()) = :days')
            ->andWhere('q.gatewayType = :type')
            ->setParameters([
                'days' => $numDaysBeforeRenewal,
                'type' => $gatewayType,
            ]);

        return $qb->getQuery()->getResult();
    }

    public function findOneByGatewayTypeAndGatewaySubscriptionId($gatewayType, $gatewaySubscriptionId)
    {
        return $this->findOneBy([
            'gatewayType' => $gatewayType,
            'gatewaySubscriptionId' => $gatewaySubscriptionId,
        ]);
    }
}
