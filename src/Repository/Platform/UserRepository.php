<?php

namespace EssentialEd\Core\Repository\Platform;

use Doctrine\DBAL\Exception;
use Doctrine\ORM\Exception\ORMException;
use EssentialEd\Core\Entity\Platform\User;
use EssentialEd\Core\Repository\EntityRepository;
use EssentialEd\Core\Repository\Platform\ProductRepository;
use Doctrine\ORM\Query\ResultSetMapping;
use InvalidArgumentException;
use RuntimeException;
use LogicException;

class UserRepository extends EntityRepository
{
   /**
    * @param mixed $contentSessionProgressItemId 
    * @return mixed 
    * @throws Exception 
    */
   public function findByContentSessionProgressItemId($contentSessionProgressItemId)
   {
      $resultSetMapping = new ResultSetMapping();

      $resultSetMapping->addEntityResult(User::class, 'u');
      $resultSetMapping->addFieldResult('u', 'id', 'id');
      $resultSetMapping->addFieldResult('u', 'first_name', 'firstName');
      $resultSetMapping->addFieldResult('u', 'last_name', 'lastName');
      $resultSetMapping->addFieldResult('u', 'email', 'email');
      $resultSetMapping->addFieldResult('u', 'username', 'username');
      $resultSetMapping->addFieldResult('u', 'user_type_id', 'userTypeId');
      $resultSetMapping->addFieldResult('u', 'district_id', 'districtId');
      $resultSetMapping->addFieldResult('u', 'school_id', 'schoolId');

      $sql = "SELECT u.* FROM user u JOIN essay_grading_status e ON u.id = e.user_id WHERE e.content_session_item_progress_id = ?";

      $query = $this->getEntityManager()->createNativeQuery($sql, $resultSetMapping);
      $query->setParameter(1, $contentSessionProgressItemId);

      return $query->getSingleResult();
   }

   public function useOriginalLearningLogicForProduct($user, $product, $config)
   {
      if ($user->getSchoolId() && ($configData = $config['schools_use_old_learning_plan_logic_for_me_we_ce'])) {
         if (isset($configData[$user->getSchoolId()]) && in_array($product->getUuid(), $configData[$user->getSchoolId()])) {
             return true;
         }
      }

      if ($product->getUuid() == $config['product_uuid']['work'] || $product->getUuid() == $config['product_uuid']['money']) {
         $productRepository = app(ProductRepository::class);
         $lessonPlan = $productRepository->getLessonPlanQueryBuilder($product->getId())->getQuery()->getOneOrNullResult();

         if ($lessonPlan && ($clpcl = $lessonPlan->getCurrentLessonPlanCourseLevel()) 
            && ($clpu = $clpcl->getCurrentLessonPlanUnit()) 
            && $clpu->getCurrentLessonPlanUnitContentItem()) {
            if ($date = $clpu->getLastCompletedContentSessionDate()) {
                  return strtotime($date) < strtotime($config['new_learning_plan_logic_for_me_we_ce_date']);
            }
         }

         return false;
      } else {
         $lessonPlanQueryBuilder = $productRepository->getLessonPlanQueryBuilder($product->getId());
         $lessonPlan = $lessonPlanQueryBuilder->whereNotNull('completed_at')
            ->orderBy('completed_at', 'DESC')
            ->getQuery()->getOneOrNullResult();

         if ($lessonPlan) {
            return strtotime($lessonPlan->completed_at) < strtotime($config['new_learning_plan_logic_for_me_we_ce_date']);
         }

         return false;
      }

      return true;
   }
}
