<?php

namespace EssentialEd\Core\Entity\Audit;

use Assert\Assert;
use DateTime;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Audit\AuditRelatedEntitiesInterface;
use EssentialEd\Core\Entity\Traits\Activatable;
use EssentialEd\Core\Repository\Audit\AuditRelatedEntitiesRepository;

/**
 * @ORM\Table("audit_related_entities")
 * @ORM\Entity(repositoryClass=AuditRelatedEntitiesRepository::class)
 */
class AuditRelatedEntities implements AuditRelatedEntitiesInterface
{
    // Column: entity_type_id
    const AUDIT_RE_ENTITY_TYPE_ID_USER = 1;
    const AUDIT_RE_ENTITY_TYPE_ID_DISTRICT = 2;
    const AUDIT_RE_ENTITY_TYPE_ID_SCHOOL = 3;
    const AUDIT_RE_ENTITY_TYPE_ID_CLASS = 4;
    const AUDIT_RE_ENTITY_TYPE_ID_REPORT = 9;

    // Column: event_category_id
    const AUDIT_RE_EVENT_CATEGORY_ID_STAFF_AUTH = 1;
    const AUDIT_RE_EVENT_CATEGORY_ID_EDUCATOR_AUTH = 2;
    const AUDIT_RE_EVENT_CATEGORY_ID_STUDENT_AUTH = 3;
    const AUDIT_RE_EVENT_CATEGORY_ID_STAFF_ACCOUNT_MANAGEMENT = 4;
    const AUDIT_RE_EVENT_CATEGORY_ID_EDUCATOR_ACCOUNT_MANAGEMENT = 5;
    const AUDIT_RE_EVENT_CATEGORY_ID_STUDENT_ACCOUNT_MANAGEMENT = 6;
    const AUDIT_RE_EVENT_CATEGORY_ID_DISTRICT_MANAGEMENT = 7;
    const AUDIT_RE_EVENT_CATEGORY_ID_SCHOOL_MANAGEMENT = 8;
    const AUDIT_RE_EVENT_CATEGORY_ID_CLASS_MANAGEMENT = 9;
    const AUDIT_RE_EVENT_CATEGORY_ID_ESSAY_GRADING = 10;
    const AUDIT_RE_EVENT_CATEGORY_ID_REPORT_EXECUTION = 11;

    // Column: event_type_id
    const AUDIT_RE_EVENT_TYPE_ID_LOGIN = 1;
    const AUDIT_RE_EVENT_TYPE_ID_FAILED_LOGIN = 2;
    const AUDIT_RE_EVENT_TYPE_ID_LOGOUT = 3;
    const AUDIT_RE_EVENT_TYPE_ID_MASQUERADE = 4;
    const AUDIT_RE_EVENT_TYPE_ID_USER_CREATED = 5;
    const AUDIT_RE_EVENT_TYPE_ID_USER_UPDATED = 6;
    const AUDIT_RE_EVENT_TYPE_ID_USER_STATUS_CHANGED = 7;
    const AUDIT_RE_EVENT_TYPE_ID_USER_CREDENTIALS_UPDATED = 8;
    const AUDIT_RE_EVENT_TYPE_ID_USER_RESET_PASSWORD_REQUESTED = 9;
    const AUDIT_RE_EVENT_TYPE_ID_USER_DELETED = 11;
    const AUDIT_RE_EVENT_TYPE_ID_USER_COURSE_RESET = 12;
    const AUDIT_RE_EVENT_TYPE_ID_USER_TABE_MAPPING_UPDATED = 13;
    const AUDIT_RE_EVENT_TYPE_ID_CONTENT_ASSIGNMENTS_UPDATED = 14;
    const AUDIT_RE_EVENT_TYPE_ID_LESSON_PLAN_UPDATED = 15;
    const AUDIT_RE_EVENT_TYPE_ID_CLASS_CREATED = 16;
    const AUDIT_RE_EVENT_TYPE_ID_CLASS_UPDATED = 17;
    const AUDIT_RE_EVENT_TYPE_ID_CLASS_ROSTER_UPDATED = 18;
    const AUDIT_RE_EVENT_TYPE_ID_ESSAY_GRADED = 19;
    const AUDIT_RE_EVENT_TYPE_ID_SCHOOL_CREATED = 20;
    const AUDIT_RE_EVENT_TYPE_ID_SCHOOL_UPDATED = 21;
    const AUDIT_RE_EVENT_TYPE_ID_DISTRICT_CREATED = 22;
    const AUDIT_RE_EVENT_TYPE_ID_DISTRICT_UPDATED = 23;
    const AUDIT_RE_EVENT_TYPE_ID_DISTRICT_CONTEXT_SWITCHED = 24;
    const AUDIT_RE_EVENT_TYPE_ID_REPORT_RAN = 25;
    const AUDIT_RE_EVENT_TYPE_ID_USER_SET_PASSWORD_FROM_ADMIN = 26;

    /**
     * @var integer
     *
     * @ORM\Id @ORM\Column(name="entity_type_id", type="integer")
     */
    protected $entityTypeId;

    /**
     * @var integer
     *
     * @ORM\Id @ORM\Column(name="entity_int_id", type="integer")
     */
    protected $entityIntId;

    /**
     * @var integer
     *
     * @ORM\Id @ORM\Column(name="audit_event_id", type="integer")
     */
    protected $auditEventId;

    /**
     * @var integer
     *
     * @ORM\Column(name="event_category_id", type="integer")
     */
    protected $eventCategoryId;

    /**
     * @var integer
     *
     * @ORM\Column(name="event_type_id", type="integer")
     */
    protected $eventTypeId;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_target", type="boolean")
     */
    protected $isTarget;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_actor", type="boolean")
     */
    protected $isActor;

    /**
     * @var DateTime
     *
     * @ORM\Column(name="occurred_at", type="datetime")
     */
    protected $occurredAt;

    /**
     * @return int
     */
    public function getEntityTypeId()
    {
        return $this->entityTypeId;
    }

    /**
     * @param $entityTypeId
     * @return AuditRelatedEntities
     */
    public function setEntityTypeId($entityTypeId)
    {
        Assert::that($entityTypeId)->inArray($this->getEntityTypeIds());
        $this->entityTypeId = $entityTypeId;
        return $this;
    }

    /**
     * @return int
     */
    public function getEntityIntId()
    {
        return $this->entityIntId;
    }

    /**
     * @param $entityIntId
     * @return AuditRelatedEntities
     */
    public function setEntityIntId($entityIntId)
    {
        Assert::thatNullOr($entityIntId)->integer()->greaterOrEqualThan(0);
        $this->entityIntId = $entityIntId;
        return $this;
    }

    /**
     * @return int
     */
    public function getAuditEventId()
    {
        return $this->auditEventId;
    }

    /**
     * @param $auditEventId
     * @return AuditRelatedEntities
     */
    public function setAuditEventId($auditEventId)
    {
        Assert::thatNullOr($auditEventId)->integer()->greaterThan(0);
        $this->auditEventId = $auditEventId;
        return $this;
    }

    /**
     * @return int
     */
    public function getEventCategoryId()
    {
        return $this->eventCategoryId;
    }

    /**
     * @param $eventCategoryId
     * @return AuditRelatedEntities
     */
    public function setEventCategoryId($eventCategoryId)
    {
        Assert::that($eventCategoryId)->inArray($this->getEventCategoryIds());
        $this->eventCategoryId = $eventCategoryId;
        return $this;
    }

    /**
     * @return int
     */
    public function getEventTypeId()
    {
        return $this->eventTypeId;
    }

    /**
     * @param $eventTypeId
     * @return AuditRelatedEntities
     */
    public function setEventTypeId($eventTypeId)
    {
        Assert::that($eventTypeId)->inArray($this->getEventTypeIds());
        $this->eventTypeId = $eventTypeId;
        return $this;
    }

    /**
     * @return bool
     */
    public function getIsTarget()
    {
        return $this->isTarget;
    }

    /**
     * @param $isTarget
     * @return AuditRelatedEntities
     */
    public function setIsTarget($isTarget)
    {
        Assert::that($isTarget)->boolean();
        $this->isTarget = $isTarget;
        return $this;
    }

    /**
     * @return bool
     */
    public function getIsActor()
    {
        return $this->isActor;
    }

    /**
     * @param $isActor
     * @return AuditRelatedEntities
     */
    public function setIsActor($isActor)
    {
        Assert::that($isActor)->boolean();
        $this->isActor = $isActor;
        return $this;
    }

    /**
     * @return DateTime
     */
    public function getOccurredAt()
    {
        return $this->occurredAt;
    }

    /**
     * @param DateTime $occurredAt
     * @return AuditRelatedEntities
     */
    public function setOccurredAt(DateTime $occurredAt)
    {
        $this->occurredAt = $occurredAt;
        return $this;
    }

    /**
     * Get entity_type_id IDs
     * @return int[]
     */
    protected function getEntityTypeIds()
    {
        return [
            self::AUDIT_RE_ENTITY_TYPE_ID_USER,
            self::AUDIT_RE_ENTITY_TYPE_ID_DISTRICT,
            self::AUDIT_RE_ENTITY_TYPE_ID_SCHOOL,
            self::AUDIT_RE_ENTITY_TYPE_ID_CLASS,
            self::AUDIT_RE_ENTITY_TYPE_ID_REPORT,
        ];
    }

    /**
     * Get event_category_id IDs
     * @return int[]
     */
    protected function getEventCategoryIds()
    {
        return [
            self::AUDIT_RE_EVENT_CATEGORY_ID_STAFF_AUTH,
            self::AUDIT_RE_EVENT_CATEGORY_ID_EDUCATOR_AUTH,
            self::AUDIT_RE_EVENT_CATEGORY_ID_STUDENT_AUTH,
            self::AUDIT_RE_EVENT_CATEGORY_ID_STAFF_ACCOUNT_MANAGEMENT,
            self::AUDIT_RE_EVENT_CATEGORY_ID_EDUCATOR_ACCOUNT_MANAGEMENT,
            self::AUDIT_RE_EVENT_CATEGORY_ID_STUDENT_ACCOUNT_MANAGEMENT,
            self::AUDIT_RE_EVENT_CATEGORY_ID_DISTRICT_MANAGEMENT,
            self::AUDIT_RE_EVENT_CATEGORY_ID_SCHOOL_MANAGEMENT,
            self::AUDIT_RE_EVENT_CATEGORY_ID_CLASS_MANAGEMENT,
            self::AUDIT_RE_EVENT_CATEGORY_ID_ESSAY_GRADING,
            self::AUDIT_RE_EVENT_CATEGORY_ID_REPORT_EXECUTION,
        ];
    }

    /**
     * Get event_type_id IDs
     * @return int[]
     */
    protected function getEventTypeIds()
    {
        return [
            self::AUDIT_RE_EVENT_TYPE_ID_LOGIN,
            self::AUDIT_RE_EVENT_TYPE_ID_FAILED_LOGIN,
            self::AUDIT_RE_EVENT_TYPE_ID_LOGOUT,
            self::AUDIT_RE_EVENT_TYPE_ID_MASQUERADE,
            self::AUDIT_RE_EVENT_TYPE_ID_USER_CREATED,
            self::AUDIT_RE_EVENT_TYPE_ID_USER_UPDATED,
            self::AUDIT_RE_EVENT_TYPE_ID_USER_STATUS_CHANGED,
            self::AUDIT_RE_EVENT_TYPE_ID_USER_CREDENTIALS_UPDATED,
            self::AUDIT_RE_EVENT_TYPE_ID_USER_RESET_PASSWORD_REQUESTED,
            self::AUDIT_RE_EVENT_TYPE_ID_USER_DELETED,
            self::AUDIT_RE_EVENT_TYPE_ID_USER_COURSE_RESET,
            self::AUDIT_RE_EVENT_TYPE_ID_USER_TABE_MAPPING_UPDATED,
            self::AUDIT_RE_EVENT_TYPE_ID_CONTENT_ASSIGNMENTS_UPDATED,
            self::AUDIT_RE_EVENT_TYPE_ID_LESSON_PLAN_UPDATED,
            self::AUDIT_RE_EVENT_TYPE_ID_CLASS_CREATED,
            self::AUDIT_RE_EVENT_TYPE_ID_CLASS_UPDATED,
            self::AUDIT_RE_EVENT_TYPE_ID_CLASS_ROSTER_UPDATED,
            self::AUDIT_RE_EVENT_TYPE_ID_ESSAY_GRADED,
            self::AUDIT_RE_EVENT_TYPE_ID_SCHOOL_CREATED,
            self::AUDIT_RE_EVENT_TYPE_ID_SCHOOL_UPDATED,
            self::AUDIT_RE_EVENT_TYPE_ID_DISTRICT_CREATED,
            self::AUDIT_RE_EVENT_TYPE_ID_DISTRICT_UPDATED,
            self::AUDIT_RE_EVENT_TYPE_ID_DISTRICT_CONTEXT_SWITCHED,
            self::AUDIT_RE_EVENT_TYPE_ID_REPORT_RAN,
            self::AUDIT_RE_EVENT_TYPE_ID_USER_SET_PASSWORD_FROM_ADMIN,
        ];
    }
}
