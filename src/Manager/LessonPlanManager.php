<?php

namespace EssentialEd\Core\Manager;

use EssentialEd\Core\Doctrine\PlatformEntityManagerInterface;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Manager\Traits\EntityManagerAware;
use EssentialEd\Core\Manager\Traits\LoggerAware;
use EssentialEd\Core\Repository\Platform\LessonPlanRepository;

/**
 * Class LessonPlanManager
 * @package EssentialEd\Core\Manager
 */
class LessonPlanManager
{
    use EntityManagerAware;
    use LoggerAware;

    /**
     * @var LessonPlanRepository
     */
    protected $lessonPlanRepository;

    /**
     * ReportJobManager constructor.
     * @param LessonPlanRepository $lessonPlanRepository
     * @param LoggerInterface $logger
     */
    public function __construct(
        LessonPlanRepository $lessonPlanRepository,
        PlatformEntityManagerInterface $entityManager,
        LoggerInterface $logger
    ) {
        $this->lessonPlanRepository = $lessonPlanRepository;
        $this->entityManager = $entityManager;
        $this->logger = $logger;
    }

    /**
     * @return LessonPlanRepository
     */
    public function getLessonPlanRepository()
    {
        return $this->lessonPlanRepository;
    }
}
