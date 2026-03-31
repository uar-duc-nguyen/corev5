<?php

namespace EssentialEd\Core\Manager;


use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventInterface;
use EssentialEd\Core\Contracts\Manager\NotificationManagerInterface;
use EssentialEd\Core\Doctrine\PlatformEntityManagerInterface;
use EssentialEd\Core\Event\EventDispatcherInterface;
use EssentialEd\Core\Exception\CoreV5Exception;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Manager\Traits\EntityManagerAware;
use EssentialEd\Core\Manager\Traits\EventDispatcherAware;
use EssentialEd\Core\Manager\Traits\LoggerAware;
use EssentialEd\Core\Repository\Platform\NotificationCountRepository;
use EssentialEd\Core\Repository\Platform\NotificationRepository;
use EssentialEd\Core\Validator\NotificationValidator;

class NotificationManager implements NotificationManagerInterface{
    use LoggerAware;
    use EventDispatcherAware;
    use EntityManagerAware;

    /**
     * @var NotificationRepository
     */
    protected $notificationRepository;

    /**
     * @var NotificationCountRepository
     */
    protected $notificationCountRepository;

    /**
     * @var NotificationValidator
     */
    protected $validator;

    public function __construct(
        NotificationRepository $notificationRepository,
        NotificationCountRepository $notificationCountRepository,
        LoggerInterface $logger,
        EventDispatcherInterface $dispatcher,
        PlatformEntityManagerInterface $entityManager,
        NotificationValidator $validator
    ) {
        $this->notificationRepository = $notificationRepository;
        $this->notificationCountRepository = $notificationCountRepository;
        $this->logger = $logger;
        $this->eventDispatcher = $dispatcher;
        $this->entityManager = $entityManager;
        $this->validator = $validator;
    }
    
    /**
     * @param array $input
     * @return NotificationEventInterface
     * @throws CoreV5Exception
     * @throws \Doctrine\DBAL\ConnectionException
     */
    public function create(array $input){
        $this->getEntityManager()->beginTransaction();

        $notification = null;

        try {
            $notification = $this->getNotificationRepository()->create($input);
    
            if(!$this->validator->validate($notification)){
                $this->getLogger()->error("Invalid input data", $input);
                throw new CoreV5Exception('Invalid notification data provided');
            }
           $this->getEntityManager()->persistAndFlush($notification);
           $this->getEntityManager()->commit(); 
        } catch (\Throwable $th) {
            //throw $th;
            $this->getEntityManager()->rollback();
            $this->getLogger()->error("Error creating notification", $input);
            throw $th;
        }

        $this->getLogger()->info("Notification created", (array($notification)));
        return $notification;
    }


    /**
     * @param array $input 
     * @return NotificationEventInterface[]
     */
    public function createBulk(array $input) {
        $notifications = [];

        foreach($input as $notification){
            try {
                $notifications[] = $this->create($notification);
            } catch (\Throwable $th) {
                $this->getLogger()->error("Error creating notification", $notification);
                throw $th;
            }
        }

        $this->getLogger()->info("Notifications created", (array($notifications)));
        return $notifications;
    }


    public function updateUserUnreadNotificationCount($userId, $notificationCategoryId){
        $this->getEntityManager()->beginTransaction();

        try {
            $notificationCount = $this->getNotificationCountRepository()->findOneBy(['userId' => $userId, 'notificationCategoryId' => $notificationCategoryId]);
            if($notificationCount){
                $notificationCount->setUnreadNotifications($notificationCount->getUnreadNotifications() + 1);
            }else{
                $notificationCount = $this->getNotificationCountRepository()->create();
                $notificationCount->setUserId($userId);
                $notificationCount->setNotificationCategoryId($notificationCategoryId);
                $notificationCount->setUnreadNotifications(1);
            }
            
            $this->getEntityManager()->persistAndFlush($notificationCount);
            $this->getEntityManager()->commit();
        } catch (\Throwable $th) {
            $this->getEntityManager()->rollback();
            $this->getLogger()->error("Error updating user unread notification count", $userId);
            throw $th;
        }
    }


    public function markNotificationsAsRead($notificationIds)
    {
        $this->getEntityManager()->beginTransaction();

        try {
            $notifications = $this->getNotificationRepository()->findBy(['id' => $notificationIds]);
            foreach($notifications as $notification){
                if(!$notification->getIsRead()){
                    $notification->setIsRead(true);

                    $notificationCount = $this->getNotificationCountRepository()->findOneBy(['userId' => $notification->getUserId(), 'notificationCategoryId' => $notification->getSortNotificationCategory()]);
                    $notificationCount->setUnreadNotifications($notificationCount->getUnreadNotifications() - 1);

                    
                    $this->getEntityManager()->persist($notification);
                    $this->getEntityManager()->persist($notificationCount);
                    $this->getEntityManager()->flush();
                }
            }
            $this->getEntityManager()->commit();
        } catch (\Throwable $th) {
            $this->getEntityManager()->rollback();
            $this->getLogger()->error("Error marking notifications as read", $notificationIds);
            throw $th;
        }
    }

    public function markNotificationsAsUnread($notificationIds)
    {
        $this->getEntityManager()->beginTransaction();

        try {
            $notifications = $this->getNotificationRepository()->findBy(['id' => $notificationIds]);
            foreach($notifications as $notification){
                if($notification->getIsRead()){
                    $notification->setIsRead(false);

                    $notificationCount = $this->getNotificationCountRepository()->findOneBy(['userId' => $notification->getUserId(), 'notificationCategoryId' => $notification->getSortNotificationCategory()]);
                    $notificationCount->setUnreadNotifications($notificationCount->getUnreadNotifications() + 1);
                    
                    $this->getEntityManager()->persist($notification);
                    $this->getEntityManager()->persist($notificationCount);
                    $this->getEntityManager()->flush();
                }
            }
            $this->getEntityManager()->commit();
        } catch (\Throwable $th) {
            $this->getEntityManager()->rollback();
            $this->getLogger()->error("Error marking notifications as read", $notificationIds);
            throw $th;
        }
    }


    public function deleteBulk($notificationIds) {
        try {
            $qb = $this->getEntityManager()->createQueryBuilder();

            $qb->delete("EssentialEd\Core\Entity\Platform\Notification", "n")
            ->where('n.id IN (:notificationIds)')
            ->setParameters([
                'notificationIds' => $notificationIds,
            ]);
            
            return $qb->getQuery()->execute();
        } catch (\Throwable $th) {
            $this->getLogger()->error("Error marking deleting notifications", $notificationIds);
            throw $th;
        }
    }

    /** @return NotificationRepository  */
    public function getNotificationRepository(){
        return $this->notificationRepository;
    }

    /**
     * Get the value of notificationCountRepository
     *
     * @return  NotificationCountRepository
     */ 
    public function getNotificationCountRepository()
    {
        return $this->notificationCountRepository;
    }
}
