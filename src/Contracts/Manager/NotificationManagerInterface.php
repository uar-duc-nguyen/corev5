<?php

namespace EssentialEd\Core\Contracts\Manager;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventInterface;
use EssentialEd\Core\Exception\CoreV5Exception;
use EssentialEd\Core\Repository\Platform\NotificationRepository;

interface NotificationManagerInterface{
    /**
     * @param array $input
     * @return NotificationEventInterface
     * @throws CoreV5Exception
     * @throws \Doctrine\DBAL\ConnectionException
     */
    public function create(array $input);

    /**
     * @param array $input
     * @return NotificationEventInterface
     * @throws CoreV5Exception
     * @throws \Doctrine\DBAL\ConnectionException
     */
    public function createBulk(array $input);

    /** @return NotificationRepository  */
    public function getNotificationRepository();
}

