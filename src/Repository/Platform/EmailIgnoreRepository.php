<?php

namespace EssentialEd\Core\Repository\Platform;

use EssentialEd\Core\Contracts\Repository\Platform\EmailIgnoreRepositoryInterface;
use EssentialEd\Core\Entity\Platform\EmailIgnore;
use EssentialEd\Core\Entity\Platform\Product;
use EssentialEd\Core\Repository\EntityRepository;
use EssentialEd\Core\Contracts\Repository\Platform\CertEarnedRepositoryInterface;
use EssentialEd\Core\Entity\Platform\CertEarned;

class EmailIgnoreRepository extends EntityRepository implements EmailIgnoreRepositoryInterface
{
    public function getByEmailAddress($emailAddress)
    {
        $qb = $this->createQueryBuilder('ei');

        $qb->select('i')
            ->from(EmailIgnore::class, 'i')

            ->where('i.emailAddress = :emailAddress')
            ->setParameter('emailAddress', $emailAddress);

        return $qb->getQuery()->getOneOrNullResult();
    }
}
