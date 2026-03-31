<?php

namespace EssentialEd\Core\Repository\Platform;

use EssentialEd\Core\Contracts\Repository\Platform\EmailIgnoreDomainRepositoryInterface;
use EssentialEd\Core\Entity\Platform\EmailIgnore;
use EssentialEd\Core\Entity\Platform\EmailIgnoreDomain;
use EssentialEd\Core\Repository\EntityRepository;
use EssentialEd\Core\Contracts\Repository\Platform\CertEarnedRepositoryInterface;
use EssentialEd\Core\Entity\Platform\CertEarned;

class EmailIgnoreDomainRepository extends EntityRepository implements EmailIgnoreDomainRepositoryInterface
{
    public function getByDomainName($domainName)
    {
        $qb = $this->createQueryBuilder('di');

        $qb->select('d')
            ->from(EmailIgnoreDomain::class, 'd')

            ->where('d.domainName = :domainName')
            ->setParameter('domainName', $domainName);

        return $qb->getQuery()->getOneOrNullResult();
    }
}
