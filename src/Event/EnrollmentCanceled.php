<?php

namespace EssentialEd\Core\Event;

use EssentialEd\Core\Entity\Payment\UserEnrollmentInterface;

class EnrollmentCanceled
{
    /**
     * @var UserEnrollmentInterface
     */
    public $enrollment;

    /**
     * @var array
     */
    public $context = [];

    public function __construct(UserEnrollmentInterface $enrollment, array $context = [])
    {
        $this->enrollment = $enrollment;
        $this->context = $context;
    }
}
