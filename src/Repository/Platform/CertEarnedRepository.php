<?php

namespace EssentialEd\Core\Repository\Platform;

use EssentialEd\Core\Repository\EntityRepository;
use EssentialEd\Core\Contracts\Repository\Platform\CertEarnedRepositoryInterface;
use EssentialEd\Core\Entity\Platform\CertEarned;

class CertEarnedRepository extends EntityRepository implements CertEarnedRepositoryInterface
{
    public function getByUsersAndCert($userIds, $certId)
    {
        $queryBuilder = $this->getEntityManager()->createQueryBuilder();
        $queryBuilder->select('ce')
            ->from(CertEarned::class, 'ce')
            ->where($queryBuilder->expr()->in('ce.userId', $userIds))
            ->andWhere($queryBuilder->expr()->eq('ce.certId', $certId));

        return $queryBuilder->getQuery()->getResult();
    }
}
