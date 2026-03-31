<?php

namespace EssentialEd\Core\Contracts\Entity\Audit;

use DateTime;
use EssentialEd\Core\Entity\Audit\AuditRelatedEntities;

interface AuditRelatedEntitiesInterface
{
    /**
     * @return int
     */
    public function getEntityTypeId();

    /**
     * @param int $entityTypeId
     * @return self
     */
    public function setEntityTypeId($entityTypeId);

    /**
     * @return int
     */
    public function getEntityIntId();

    /**
     * @param int $entityIntId
     * @return self
     */
    public function setEntityIntId($entityIntId);

    /**
     * @return int
     */
    public function getAuditEventId();

    /**
     * @param int $auditEventId
     * @return AuditRelatedEntitiesInterface
     */
    public function setAuditEventId($auditEventId);

    /**
     * @return int
     */
    public function getEventCategoryId();

    /**
     * @param int $eventCategoryId
     * @return self
     */
    public function setEventCategoryId($eventCategoryId);

    /**
     * @return int
     */
    public function getEventTypeId();

    /**
     * @param int $eventTypeId
     * @return self
     */
    public function setEventTypeId($eventTypeId);

    /**
     * @return bool
     */
    public function getIsTarget();

    /**
     * @param bool $isTarget
     * @return self
     */
    public function setIsTarget($isTarget);

    /**
     * @return bool
     */
    public function getIsActor();

    /**
     * @param bool $isActor
     * @return AuditRelatedEntities
     */
    public function setIsActor($isActor);

    /**
     * @return DateTime
     */
    public function getOccurredAt();

    /**
     * @param DateTime $occurredAt
     * @return self
     */
    public function setOccurredAt(DateTime $occurredAt);
}
