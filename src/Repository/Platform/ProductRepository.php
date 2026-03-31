<?php

namespace EssentialEd\Core\Repository\Platform;

use EssentialEd\Core\Repository\EntityRepository;
use EssentialEd\Core\Contracts\Repository\Platform\ProductRepositoryInterface;
use EssentialEd\Core\Entity\Platform\Product;
use EssentialEd\Core\Entity\Platform\LessonPlanUnit;
use EssentialEd\Core\Entity\Platform\LessonPlanCourseLevel;
use EssentialEd\Core\Entity\Platform\LessonPlan;
use EssentialEd\Core\Entity\Platform\Unit;
use EssentialEd\Core\Doctrine\PlatformEntityManager;
use Doctrine\ORM\Query\Expr\Join;

class ProductRepository extends EntityRepository implements ProductRepositoryInterface
{

    public function getProductByUuid($productUuid)
    {
        $qb = $this->createQueryBuilder('product');

        $qb->select('p')
            ->from(Product::class, 'p')
            ->where('p.uuid = :productUuid')
            ->setParameter('productUuid', $productUuid);

        return $qb->getQuery()->getSingleResult();
    }

    public function getLessonPlanUnitsList($userId, $productId)
    {
        $qb = $this->createQueryBuilder('p');

        $qb->select('u.id, u.name')
            ->join(LessonPlan::class, 'lp', Join::WITH, 'lp.productId = p.id')
            ->join(LessonPlanCourseLevel::class, 'lpcl', Join::WITH, 'lpcl.lessonPlanId = lp.id')
            ->join(LessonPlanUnit::class, 'lpu', Join::WITH, 'lpu.lessonPlanCourseLevelId = lpcl.id')
            ->join(Unit::class, 'u', Join::WITH, 'u.id = lpu.unitId')
            ->where('lp.userId = :userId')
            ->andWhere('lp.productId = :productId')
            ->setParameter('userId', $userId)
            ->setParameter('productId', $productId);
            
        return $qb->getQuery()->getResult(\Doctrine\ORM\Query::HYDRATE_ARRAY);
    }

    public function getLessonPlanQueryBuilder($productId)
    {
        $qb = $this->createQueryBuilder('p');

        $qb->select('lp')
            ->join(LessonPlan::class, 'lp', Join::WITH, 'lp.productId = p.id')
            ->where('lp.productId = :productId')
            ->setParameter('productId', $productId);
            
        return $qb;
    }
}
