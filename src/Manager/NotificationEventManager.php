<?php

namespace EssentialEd\Core\Manager;

use EssentialEd\Core\Manager\Traits\EntityManagerAware;
use EssentialEd\Core\Manager\Traits\EventDispatcherAware;
use EssentialEd\Core\Manager\Traits\LoggerAware;

use EssentialEd\Core\Contracts\Manager\NotificationEventManagerInterface;
use EssentialEd\Core\Event\EventDispatcherInterface;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Repository\Platform\NotificationEventRepository;
use EssentialEd\Core\Validator\NotificationEventValidator;
use Error;
use EssentialEd\Core\Doctrine\PlatformEntityManagerInterface;
use EssentialEd\Core\Entity\Platform\User;
use EssentialEd\Core\Exception\CoreV5Exception;
use Exception;

/** @package EssentialEd\Core\Manager */
class NotificationEventManager implements NotificationEventManagerInterface
{
    use EntityManagerAware;
    use EventDispatcherAware;
    use LoggerAware;

    /**
     * @var NotificationEventRepository
     */
    protected $notificationEventRepository;

    /**
     * @var NotificationEventValidator
     */
    protected $validator;

    /**
     * @param NotificationEventRepository $notificationEventRepository 
     * @param LoggerInterface $logger 
     * @param EventDispatcherInterface $dispatcher 
     * @param NotificationEventValidator $validator 
     * @return void 
     */
    public function __construct(
        NotificationEventRepository $notificationEventRepository,
        LoggerInterface $logger,
        EventDispatcherInterface $dispatcher,
        NotificationEventValidator $validator,
        PlatformEntityManagerInterface $entityManager
    ) {
        $this->notificationEventRepository = $notificationEventRepository;
        $this->logger = $logger;
        $this->eventDispatcher = $dispatcher;
        $this->validator = $validator;
        $this->entityManager = $entityManager;
    }

    public function create(array $input)
    {
        $this->getEntityManager()->beginTransaction();

        $notificationEvent = null;

        try {
            $notificationEvent = $this->getNotificationEventRepository()->create($input);

            if (!$this->validator->validate($notificationEvent)) {
                $this->getLogger()->error("Invalid input data", $notificationEvent->toArray());
                throw new CoreV5Exception("Could not create notification event. Invalid input data");
            }
            
            $this->getEntityManager()->persistAndFlush($notificationEvent);
            $this->getEntityManager()->commit();
        } catch (\Throwable $th) {
            //throw $th;
            $this->getEntityManager()->rollback();
            $this->getLogger()->error("Could not create notification event");
            throw $th;
        }

        $this->getLogger()->info("Notification event created", (array)$notificationEvent);
        return $notificationEvent;
    }

    /** @return EssentialEd\Core\Contracts\Manager\NotificationEventRepository  */
    public function getNotificationEventRepository()
    {
        return $this->notificationEventRepository;
    }

    /**
     * Get the value of validator
     *
     * @return  NotificationEventValidator
     */
    public function getValidator()
    {
        return $this->validator;
    }
}
