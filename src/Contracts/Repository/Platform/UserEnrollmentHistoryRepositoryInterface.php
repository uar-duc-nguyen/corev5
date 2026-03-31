<?php

namespace EssentialEd\Core\Contracts\Repository\Platform;

use EssentialEd\Core\Entity\Payment\UserEnrollmentInterface;
use EssentialEd\Core\Repository\Payment\BundleRepository;

interface UserEnrollmentHistoryRepositoryInterface
{
    public function createFromEnrollment(
        UserEnrollmentInterface $enrollment,
        BundleRepository $bundleRepository,
        array $context = []
    );
}
