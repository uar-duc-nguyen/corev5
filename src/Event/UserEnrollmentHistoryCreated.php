<?php

namespace EssentialEd\Core\Event;

use EssentialEd\Core\Contracts\Entity\Platform\UserEnrollmentHistoryInterface;

class UserEnrollmentHistoryCreated
{
    /**
     * @var UserEnrollmentHistoryInterface
     */
    public $userEnrollmentHistory;

    public function __construct(UserEnrollmentHistoryInterface $userEnrollmentHistory)
    {
        $this->userEnrollmentHistory = $userEnrollmentHistory;
    }
}