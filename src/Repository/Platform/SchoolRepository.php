<?php
namespace EssentialEd\Core\Repository\Platform;

use Doctrine\ORM\Query\Expr\Join;
use EssentialEd\Core\Contracts\Entity\Platform\SchoolInterface;
use EssentialEd\Core\Contracts\Repository\Platform\SchoolRepositoryInterface;
use EssentialEd\Core\Entity\Platform\School;
use EssentialEd\Core\Entity\Platform\User;
use EssentialEd\Core\Repository\EntityRepository;

/**
 * Class SchoolRepository
 * @package EssentialEd\Core\Repository\Platform
 */
class SchoolRepository extends EntityRepository implements SchoolRepositoryInterface
{

    /**
     * @param $userId
     *
     * @return SchoolInterface|null
     */
    public function getByUserId($userId)
    {
        $qb = $this->getEntityManager()->createQueryBuilder();
        $qb->select('s')
            ->from(School::class, 's')
            ->join(User::class, 'u', Join::WITH, 's.id = u.schoolId')
            ->where($qb->expr()->eq('u.id', $userId));

        return $qb->getQuery()->getSingleResult();
    }
}