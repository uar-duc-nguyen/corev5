<?php

namespace EssentialEd\Core\Contracts\Manager;

use EssentialEd\Core\Contracts\Entity\Platform\NotificationEventInterface;
use EssentialEd\Core\Exception\CoreV5Exception;
use EssentialEd\Core\Repository\Platform\NotificationEventRepository;

interface NotificationEventManagerInterface
{
    /**
     * @param array $input
     * @return NotificationEventInterface
     * @throws CoreV5Exception
     * @throws \Doctrine\DBAL\ConnectionException
     */
    public function create(array $input);

    /** @return NotificationEventRepository  */
    public function getNotificationEventRepository();
}
