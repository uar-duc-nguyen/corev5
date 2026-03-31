<?php

namespace EssentialEd\Core\Repository\Audit;

use EssentialEd\Core\Entity\Audit\AuditEvent;
use EssentialEd\Core\Repository\EntityRepository;

class AuditEventRepository extends EntityRepository
{
    public function create(array $attributes = array())
    {
        $entityManager = $this->getEntityManager();
        $auditEvent = (new AuditEvent())
            ->setOccurredAt($attributes['occurred_at'])
            ->setEventTypeId($attributes['event_type_id'])
            ->setIp($attributes['ip'])
            ->setSystemName($attributes['system_name'])
            ->setScriptName($attributes['script_name'])
            ->setAuthIdType($attributes['auth_id_type'])
            ->setAuthIdValue($attributes['auth_id_value'])
            ->setSessionIdHashPrefix($attributes['session_id_hash_prefix'])
            ->setServerIdPrefix($attributes['server_id_prefix'])
            ->setRequestId($attributes['request_id'])
            ->setData($attributes['data'])
            ->setProcessed(AuditEvent::AUDIT_EVENT_NOT_PROCESSED);

        $entityManager->persist($auditEvent);
        $entityManager->flush();

        return $auditEvent;
    }
}
