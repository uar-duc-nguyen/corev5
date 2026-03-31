<?php

namespace EssentialEd\Core\Contracts\Entity\Audit;

use DateTime;
use EssentialEd\Core\Entity\Audit\AuditEvent;

interface AuditEventInterface
{
    /**
     * @return DateTime
     */
    public function getOccurredAt();

    /**
     * @param DateTime $occurredAt
     * @return AuditEvent
     */
    public function setOccurredAt(DateTime $occurredAt);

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
     * @return string
     */
    public function getIp();

    /**
     * @param string $ip
     * @return AuditEvent
     */
    public function setIp($ip);

    /**
     * @return string
     */
    public function getSystemName();

    /**
     * @param string $systemName
     * @return AuditEvent
     */
    public function setSystemName($systemName);

    /**
     * @return string
     */
    public function getScriptName();

    /**
     * @param string $scriptName
     * @return AuditEvent
     */
    public function setScriptName($scriptName);

    /**
     * @return string
     */
    public function getAuthIdType();

    /**
     * @param string $authIdType
     * @return AuditEvent
     */
    public function setAuthIdType($authIdType);

    /**
     * @return string
     */
    public function getAuthIdValue();

    /**
     * @param string $scriptName
     * @return AuditEvent
     */
    public function setAuthIdValue($authIdValue);

    /**
     * @return string
     */
    public function getSessionIdHashPrefix();

    /**
     * @param string $sessionIdHashPrefix
     * @return AuditEvent
     */
    public function setSessionIdHashPrefix($sessionIdHashPrefix);

    /**
     * @return string
     */
    public function getServerIdPrefix();

    /**
     * @param string $serverIdPrefix
     * @return AuditEvent
     */
    public function setServerIdPrefix($serverIdPrefix);

    /**
     * @return string
     */
    public function getRequestId();

    /**
     * @param string $requestId
     * @return AuditEvent
     */
    public function setRequestId($requestId);

    /**
     * @return string
     */
    public function getData();

    /**
     * @param string $data
     * @return AuditEvent
     */
    public function setData($data);

    /**
     * @return bool
     */
    public function getProcessed();

    /**
     * @param bool $processed
     * @return AuditEvent
     */
    public function setProcessed($processed);
}
