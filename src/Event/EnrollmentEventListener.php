<?php

namespace EssentialEd\Core\Event;

use EssentialEd\Core\Contracts\Entity\Platform\UserEnrollmentHistoryInterface;
use EssentialEd\Core\Doctrine\PlatformEntityManagerInterface;
use EssentialEd\Core\Entity\Payment\UserEnrollmentInterface;
use EssentialEd\Core\Repository\Payment\BundleRepository;
use EssentialEd\Core\Repository\Platform\UserEnrollmentHistoryRepository;

/**
 * Class EnrollmentEventListener
 * @package EssentialEd\Core\EventListener
 */
class EnrollmentEventListener
{
    /**
     * @var PlatformEntityManagerInterface
     */
    protected $em;

    /**
     * @var BundleRepository
     */
    protected $bundleRepository;

    /**
     * @var UserEnrollmentHistoryRepositoryInterface
     */
    protected $enrollmentHistoryRepository;

    /**
     * EnrollmentEventListener constructor.
     * @param PlatformEntityManagerInterface $em
     * @param UserEnrollmentHistoryRepository $enrollmentHistoryRepository
     */
    public function __construct(
        PlatformEntityManagerInterface $em,
        BundleRepository $bundleRepository,
        UserEnrollmentHistoryRepository $enrollmentHistoryRepository
    )
    {
        $this->em = $em;
        $this->bundleRepository = $bundleRepository;
        $this->enrollmentHistoryRepository = $enrollmentHistoryRepository;
    }

    public function onCreated(UserEnrollmentInterface $enrollment, $context = [])
    {
        $this->createAndSave($enrollment, $context);
    }

    public function onUpdated(UserEnrollmentInterface $enrollment, $context = [])
    {
        $this->createAndSave($enrollment, $context);
    }

    protected function createAndSave(UserEnrollmentInterface $enrollment, $context)
    {
        $enrollmentHistory = $this->enrollmentHistoryRepository->createFromEnrollment($enrollment, $this->bundleRepository, $context);

        if (!$enrollmentHistory instanceof UserEnrollmentHistoryInterface) {
            return;
        }

        $this->em->persist($enrollmentHistory);
        $this->em->flush();
    }
}
