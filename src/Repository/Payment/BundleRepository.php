<?php

namespace EssentialEd\Core\Repository\Payment;

use Doctrine\ORM\Query\QueryException;
use EssentialEd\Core\Entity\Payment\Bundle;
use EssentialEd\Core\Repository\EntityRepository;
use EssentialEd\Core\Service\UpgradeOptionLogicEntity;

class BundleRepository extends EntityRepository
{

    /**
     * @param $uuid
     * @return array<\EssentialEd\Core\Entity\Payment\Bundle> | null
     */
    public function getByUuid($uuid)
    {
        $qb = $this->createQueryBuilder('q');

        $qb
            ->where('q.uuid = :uuid')
            ->setParameters(
                [
                    'uuid' => $uuid,
                ]
            );

        return $qb->getQuery()->getResult();
    }

    /**
     * @param $bundleUUID
     * @return mixed
     */
    public function getLifetimePriceByBundleUuid($bundleUUID)
    {
        $qb = $this->createQueryBuilder('B');

        return $qb->select('BPO.amount')
            ->innerJoin('B.bundlePaymentOptions', 'BPO')
            ->andWhere('B.uuid = ?1')
            ->andWhere('BPO.paymentOptionId = ?2')
            ->setParameter(1, $bundleUUID)
            ->setParameter(2, UpgradeOptionLogicEntity::LIFETIME_PAYMENT_OPTION_ID)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * @param $bundleUUID
     * @return mixed
     */
    public function getMonthlyPriceByBundleUuid($bundleUUID)
    {
        $qb = $this->createQueryBuilder('B');

        return $qb->select('BPO.amount')
            ->innerJoin('B.bundlePaymentOptions', 'BPO')
            ->andWhere('B.uuid = ?1')
            ->andWhere('BPO.paymentOptionId = ?2')
            ->setParameter(1, $bundleUUID)
            ->setParameter(2, UpgradeOptionLogicEntity::MONTHLY_PAYMENT_OPTION_ID)
            ->getQuery()
            ->getSingleScalarResult();
    }


    /**
     * @param $bundleUUID
     * @param $discountClassUUUID
     *
     * @return mixed
     * @throws QueryException
     */
    public function getDiscountedMonthlyPriceByBundleUuid($bundleUUID, $discountClassUUUID)
    {
        $qb = $this->createQueryBuilder('B');
        $query = $qb->select('DCBPO.discountedAmount')
            ->innerJoin('B.bundlePaymentOptions', 'BPO')
            ->innerJoin('BPO.discountClasses', 'DC')
            ->innerJoin('DC.discountClassBundlePaymentOption', 'DCBPO')
            ->andWhere('B.uuid = ?1')
            ->andWhere('BPO.paymentOptionId = ?2')
            ->andWhere('DC.uuid = ?3')
            ->setParameter(1, $bundleUUID)
            ->setParameter(2, UpgradeOptionLogicEntity::MONTHLY_PAYMENT_OPTION_ID)
            ->setParameter(3, $discountClassUUUID)
            ->getQuery();

        return $query->getSingleScalarResult();
    }
}
