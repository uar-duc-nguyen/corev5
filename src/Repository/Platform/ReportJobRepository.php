<?php

namespace EssentialEd\Core\Repository\Platform;

use EssentialEd\Core\Contracts\Entity\Platform\ReportJobInterface;
use EssentialEd\Core\Repository\EntityRepository;

class ReportJobRepository extends EntityRepository
{

    /**
     * @param \DateTime $created_at
     * @return array<ReportJobInterface> | null
     */
    public function getByCreatedAt(\DateTime $created_at)
    {
        $qb = $this->createQueryBuilder('q');

        $qb->where('q.createdAt < :createdAt')
            ->setParameters(
                [
                    'createdAt' => $created_at->format('Y-m-d H:i:s'),
                ]
            );

        return $qb->getQuery()->getResult();
    }
}
