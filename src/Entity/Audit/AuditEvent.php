<?php

namespace EssentialEd\Core\Entity\Audit;

use Assert\Assert;
use DateTime;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Audit\AuditEventInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Repository\Audit\AuditEventRepository;

/**
 * @ORM\Table("audit_event")
 * @ORM\Entity(repositoryClass=AuditEventRepository::class)
 */
class AuditEvent implements AuditEventInterface
{
    use IdAware;

    // Column: event_type_id
    const AUDIT_EVENT_TYPE_ID_LOGIN = 1;
    const AUDIT_EVENT_TYPE_ID_FAILED_LOGIN = 2;
    const AUDIT_EVENT_TYPE_ID_LOGOUT = 3;
    const AUDIT_EVENT_TYPE_ID_MASQUERADE = 4;
    const AUDIT_EVENT_TYPE_ID_USER_CREATED = 5;
    const AUDIT_EVENT_TYPE_ID_USER_UPDATED = 6;
    const AUDIT_EVENT_TYPE_ID_USER_STATUS_CHANGED = 7;
    const AUDIT_EVENT_TYPE_ID_USER_CREDENTIALS_UPDATED = 8;
    const AUDIT_EVENT_TYPE_ID_USER_RESET_PASSWORD_REQUESTED = 9;
    const AUDIT_EVENT_TYPE_ID_USER_DELETED = 11;
    const AUDIT_EVENT_TYPE_ID_USER_COURSE_RESET = 12;
    const AUDIT_EVENT_TYPE_ID_USER_TABE_MAPPING_UPDATED = 13;
    const AUDIT_EVENT_TYPE_ID_CONTENT_ASSIGNMENTS_UPDATED = 14;
    const AUDIT_EVENT_TYPE_ID_LESSON_PLAN_UPDATED = 15;
    const AUDIT_EVENT_TYPE_ID_CLASS_CREATED = 16;
    const AUDIT_EVENT_TYPE_ID_CLASS_UPDATED = 17;
    const AUDIT_EVENT_TYPE_ID_CLASS_ROSTER_UPDATED = 18;
    const AUDIT_EVENT_TYPE_ID_ESSAY_GRADED = 19;
    const AUDIT_EVENT_TYPE_ID_SCHOOL_CREATED = 20;
    const AUDIT_EVENT_TYPE_ID_SCHOOL_UPDATED = 21;
    const AUDIT_EVENT_TYPE_ID_DISTRICT_CREATED = 22;
    const AUDIT_EVENT_TYPE_ID_DISTRICT_UPDATED = 23;
    const AUDIT_EVENT_TYPE_ID_DISTRICT_CONTEXT_SWITCHED = 24;
    const AUDIT_EVENT_TYPE_ID_REPORT_RAN = 25;
    const AUDIT_EVENT_TYPE_ID_USER_SET_PASSWORD_FROM_ADMIN = 26;

    // Column system_name
    const AUDIT_EVENT_SYSTEM_NAME_PLATFORM = 'platform';
    const AUDIT_EVENT_SYSTEM_NAME_API = 'api';
    const AUDIT_EVENT_SYSTEM_NAME_QUEUE = 'queue';
    const AUDIT_EVENT_SYSTEM_NAME_ADMIN = 'admin';


    // Column auth_id_type
    const AUDIT_EVENT_AUTH_ID_TYPE_USER = 'user';
    const AUDIT_EVENT_AUTH_ID_TYPE_API_KEY = 'api_key';
    const AUDIT_EVENT_AUTH_ID_TYPE_SSO_CONFIGURATION = 'sso_configuration';
    const AUDIT_EVENT_AUTH_ID_TYPE_SCRIPT = 'script';
    const AUDIT_EVENT_AUTH_ID_TYPE_NONE = 'none';

    // Column processed
    const AUDIT_EVENT_PROCESSED = true;
    const AUDIT_EVENT_NOT_PROCESSED = false;

    /**
     * @var DateTime
     *
     * @ORM\Column(name="occurred_at", type="datetime")
     */
    protected $occurredAt;

    /**
     * @var integer
     *
     * @ORM\Column(name="event_type_id", type="integer")
     */
    protected $eventTypeId;

    /**
     * @var string
     *
     * @ORM\Column(name="ip", type="string")
     */
    protected $ip;

    /**
     * @var string
     *
     * @ORM\Column(name="system_name", type="string")
     */
    protected $systemName;

    /**
     * @var string
     *
     * @ORM\Column(name="script_name", type="string")
     */
    protected $scriptName;

    /**
     * @var string
     *
     * @ORM\Column(name="auth_id_type", type="string")
     */
    protected $authIdType;

    /**
     * @var integer
     *
     * @ORM\Column(name="auth_id_value", type="integer")
     */
    protected $authIdValue;

    /**
     * @var string
     *
     * @ORM\Column(name="session_id_hash_prefix", type="string")
     */
    protected $sessionIdHashPrefix;

    /**
     * @var string
     *
     * @ORM\Column(name="server_id_prefix", type="string")
     */
    protected $serverIdPrefix;

    /**
     * @var string
     *
     * @ORM\Column(name="request_id", type="string")
     */
    protected $requestId;

    /**
     * @var string
     *
     * @ORM\Column(name="data", type="string")
     */
    protected $data;

    /**
     * @var boolean
     *
     * @ORM\Column(name="processed", type="boolean")
     */
    protected $processed;

    /**
     * @return DateTime
     */
    public function getOccurredAt()
    {
        return $this->occurredAt;
    }

    /**
     * @param DateTime $occurredAt
     * @return AuditEvent
     */
    public function setOccurredAt(DateTime $occurredAt)
    {
        $this->occurredAt = $occurredAt;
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
     * @param int $eventTypeId
     * @return AuditEvent
     */
    public function setEventTypeId($eventTypeId)
    {
        Assert::that($eventTypeId)->inArray($this->getEventTypeIds());
        $this->eventTypeId = $eventTypeId;
        return $this;
    }

    /**
     * @return string
     */
    public function getIp()
    {
        return $this->ip;
    }

    /**
     * @param string $ip
     * @return AuditEvent
     */
    public function setIp($ip)
    {
        Assert::thatNullOr($ip)->string();
        $this->ip = $ip;
        return $this;
    }

    /**
     * @return string
     */
    public function getSystemName()
    {
        return $this->systemName;
    }

    /**
     * @param string $systemName
     * @return AuditEvent
     */
    public function setSystemName($systemName)
    {
        Assert::that($systemName)->inArray($this->getSystemNames());
        $this->systemName = $systemName;
        return $this;
    }

    /**
     * @return string
     */
    public function getScriptName()
    {
        return $this->scriptName;
    }

    /**
     * @param string $scriptName
     * @return AuditEvent
     */
    public function setScriptName($scriptName)
    {
        Assert::thatNullOr($scriptName)->string();
        $this->scriptName = $scriptName;
        return $this;
    }

    /**
     * @return string
     */
    public function getAuthIdType()
    {
        return $this->authIdType;
    }

    /**
     * @param string $authIdType
     * @return AuditEvent
     */
    public function setAuthIdType($authIdType)
    {
        Assert::that($authIdType)->inArray($this->getAuthIdTypes());
        $this->authIdType = $authIdType;
        return $this;
    }

    /**
     * @return string
     */
    public function getAuthIdValue()
    {
        return $this->authIdValue;
    }

    /**
     * @param integer $authIdValue
     * @return AuditEvent
     */
    public function setAuthIdValue($authIdValue)
    {
        Assert::thatNullOr($authIdValue)->integer();
        $this->authIdValue = $authIdValue;
        return $this;
    }

    /**
     * @return string
     */
    public function getSessionIdHashPrefix()
    {
        return $this->sessionIdHashPrefix;
    }

    /**
     * @param string $sessionIdHashPrefix
     * @return AuditEvent
     */
    public function setSessionIdHashPrefix($sessionIdHashPrefix)
    {
        Assert::thatNullOr($sessionIdHashPrefix)->string();
        $this->sessionIdHashPrefix = $sessionIdHashPrefix;
        return $this;
    }

    /**
     * @return string
     */
    public function getServerIdPrefix()
    {
        return $this->serverIdPrefix;
    }

    /**
     * @param string $serverIdPrefix
     * @return AuditEvent
     */
    public function setServerIdPrefix($serverIdPrefix)
    {
        Assert::thatNullOr($serverIdPrefix)->string();
        $this->serverIdPrefix = $serverIdPrefix;
        return $this;
    }

    /**
     * @return string
     */
    public function getRequestId()
    {
        return $this->requestId;
    }

    /**
     * @param string $requestId
     * @return AuditEvent
     */
    public function setRequestId($requestId)
    {
        Assert::thatNullOr($requestId)->string();
        $this->requestId = $requestId;
        return $this;
    }

    /**
     * @return string
     */
    public function getData()
    {
        return $this->data;
    }

    /**
     * @param string $data
     * @return AuditEvent
     */
    public function setData($data)
    {
        Assert::thatNullOr($data)->string();
        $this->data = $data;
        return $this;
    }

    /**
     * @return boolean
     */
    public function getProcessed()
    {
        return $this->processed;
    }

    /**
     * @param boolean $processed
     * @return AuditEvent
     */
    public function setProcessed($processed)
    {
        Assert::that($processed)->boolean();
        $this->processed = $processed;
        return $this;
    }

    /**
     * Get system_name values
     * @return array
     */
    protected function getSystemNames()
    {
        return [
            self::AUDIT_EVENT_SYSTEM_NAME_PLATFORM,
            self::AUDIT_EVENT_SYSTEM_NAME_API,
            self::AUDIT_EVENT_SYSTEM_NAME_QUEUE,
            self::AUDIT_EVENT_SYSTEM_NAME_ADMIN,
        ];
    }

    /**
     * Get auth_id_type values
     * @return array
     */
    protected function getAuthIdTypes()
    {
        return [
            self::AUDIT_EVENT_AUTH_ID_TYPE_USER,
            self::AUDIT_EVENT_AUTH_ID_TYPE_API_KEY,
            self::AUDIT_EVENT_AUTH_ID_TYPE_SSO_CONFIGURATION,
            self::AUDIT_EVENT_AUTH_ID_TYPE_SCRIPT,
            self::AUDIT_EVENT_AUTH_ID_TYPE_NONE
        ];
    }

    /**
     * Get event_type_id IDs
     * @return int[]
     */
    protected function getEventTypeIds()
    {
        return [
            self::AUDIT_EVENT_TYPE_ID_LOGIN,
            self::AUDIT_EVENT_TYPE_ID_FAILED_LOGIN,
            self::AUDIT_EVENT_TYPE_ID_LOGOUT,
            self::AUDIT_EVENT_TYPE_ID_MASQUERADE,
            self::AUDIT_EVENT_TYPE_ID_USER_CREATED,
            self::AUDIT_EVENT_TYPE_ID_USER_UPDATED,
            self::AUDIT_EVENT_TYPE_ID_USER_STATUS_CHANGED,
            self::AUDIT_EVENT_TYPE_ID_USER_CREDENTIALS_UPDATED,
            self::AUDIT_EVENT_TYPE_ID_USER_RESET_PASSWORD_REQUESTED,
            self::AUDIT_EVENT_TYPE_ID_USER_DELETED,
            self::AUDIT_EVENT_TYPE_ID_USER_COURSE_RESET,
            self::AUDIT_EVENT_TYPE_ID_USER_TABE_MAPPING_UPDATED,
            self::AUDIT_EVENT_TYPE_ID_CONTENT_ASSIGNMENTS_UPDATED,
            self::AUDIT_EVENT_TYPE_ID_LESSON_PLAN_UPDATED,
            self::AUDIT_EVENT_TYPE_ID_CLASS_CREATED,
            self::AUDIT_EVENT_TYPE_ID_CLASS_UPDATED,
            self::AUDIT_EVENT_TYPE_ID_CLASS_ROSTER_UPDATED,
            self::AUDIT_EVENT_TYPE_ID_ESSAY_GRADED,
            self::AUDIT_EVENT_TYPE_ID_SCHOOL_CREATED,
            self::AUDIT_EVENT_TYPE_ID_SCHOOL_UPDATED,
            self::AUDIT_EVENT_TYPE_ID_DISTRICT_CREATED,
            self::AUDIT_EVENT_TYPE_ID_DISTRICT_UPDATED,
            self::AUDIT_EVENT_TYPE_ID_DISTRICT_CONTEXT_SWITCHED,
            self::AUDIT_EVENT_TYPE_ID_REPORT_RAN,
            self::AUDIT_EVENT_TYPE_ID_USER_SET_PASSWORD_FROM_ADMIN,
        ];
    }
}
