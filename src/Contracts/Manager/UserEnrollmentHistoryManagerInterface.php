<?php

namespace EssentialEd\Core\Contracts\Manager;

use EssentialEd\Core\Entity\Payment\UserEnrollmentInterface;
use EssentialEd\Core\Exception\CoreV5Exception;

interface UserEnrollmentHistoryManagerInterface
{

    /**
     * @param array $input
     * @return UserEnrollmentInterface
     * @throws CoreV5Exception
     * @throws \Doctrine\DBAL\ConnectionException
     */
    public function create(array $input);

    /**
     * @return \EssentialEd\Core\Repository\Platform\UserEnrollmentHistoryRepository
     */
    public function getUserEnrollmentHistoryRepository();
}