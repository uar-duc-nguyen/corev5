<?php

namespace EssentialEd\Core\Repository\Platform;

use EssentialEd\Core\Repository\EntityRepository;
use EssentialEd\Core\Entity\Platform\Notification;
use EssentialEd\Core\Entity\Platform\NotificationEvent;

class NotificationRepository extends EntityRepository
{
    public function getNotificationsByUser($userId, $count = false, $filters = [])
    {
        $qb = $this->createQueryBuilder('n');
        $qb->select('count(n.id)')
            ->where('n.userId = :userId')
            ->setParameter('userId', $userId);

        foreach ($filters as $key => $value) {
            $qb->andWhere('n.'. $key . '=' . ' :' . $key)
                ->setParameter($key, $value);
        }
        return $count ? $qb->getQuery()->getSingleScalarResult() : $qb->getQuery()->getResult();
    }

    public function getNotificationsByUserPaginated($userId, $page = 1, $limit = 10, $orderColumn = null, $orderDirection = "DESC", $filters = [])
    {
        $notificationMeta = $this->getEntityManager()->getClassMetadata(Notification::class);
        $notificationEventMetaData = $this->getEntityManager()->getClassMetadata(NotificationEvent::class);

        $orderTablePrefix = 'n';
        
        $qb = $this->createQueryBuilder('n');

        if(!$notificationMeta->hasField($orderColumn)) {
            $qb->join('n.notificationEvent', 'ne');

            if((!$notificationEventMetaData->hasField($orderColumn))){
                $qb->join('ne.notificationEventType', 'net');
                $orderTablePrefix = 'net';
            }else{
                $orderTablePrefix = 'ne';
            }
        }

        $qb->select('n')
            ->where('n.userId = :userId')
            ->setParameter('userId', $userId);

        foreach ($filters as $key => $value) {
            if (is_array($value)) {
                $qb->andWhere('n.'. $key . ' IN (:' . $key . ')');
            } else {
                $qb->andWhere('n.'. $key . ' = ' . ' :' . $key);
            }

            $qb->setParameter($key, $value);
        }

        if(!is_null($orderColumn)){
            $qb->orderBy($orderTablePrefix.'.'.$orderColumn, $orderDirection);
        }
        
        if($orderColumn != 'createdAt'){
            $qb->addOrderBy('n.createdAt', 'DESC');
        }
        
        
        $qb->setFirstResult(($page - 1) * $limit)
           ->setMaxResults($limit);

        return $qb->getQuery()->getResult();
    }

    public function getFilteredNotifications($filters = [])
    {
        $qb = $this->createQueryBuilder('notification')
                    ->join("notification.notificationEvent", "notificationEvent")
                    ->join("notificationEvent.notificationEventType", "notificationEventType");
                    
        $filterIndex = 0;

        foreach($filters as $key => $value) {
            $keyArray = explode(".", $key);
            $parameter = isset($keyArray[1]) ? $keyArray[1] : $keyArray[0];

            if($filterIndex == 0) {
                $qb->where($key. '=' . ' :' . $parameter)->setParameter($parameter, $value);
                $filterIndex += 1;
            }else{
                $qb->andWhere($key. '=' . ' :' . $parameter)->setParameter($parameter, $value);
            }
        } 

        return $qb->getQuery()->getResult();
    }
}
