<?php

namespace EssentialEd\Core\Repository\Audit;

use EssentialEd\Core\Entity\Audit\AuditRelatedEntities;
use EssentialEd\Core\Repository\EntityRepository;

class AuditRelatedEntitiesRepository extends EntityRepository
{
    public function create(array $attributes = array())
    {
        $entityManager = $this->getEntityManager();
        $auditRelatedEntities = (new AuditRelatedEntities())
            ->setEntityTypeId($attributes['entity_type_id'])
            ->setEntityIntId($attributes['entity_int_id'])
            ->setAuditEventId($attributes['audit_event_id'])
            ->setEventCategoryId($attributes['event_category_id'])
            ->setEventTypeId($attributes['event_type_id'])
            ->setIsTarget($attributes['is_target'])
            ->setIsActor($attributes['is_actor'])
            ->setOccurredAt($attributes['occurred_at']);
        $entityManager->persist($auditRelatedEntities);
        $entityManager->flush();
        return $auditRelatedEntities;
    }
}
