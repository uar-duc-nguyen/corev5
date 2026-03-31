<?php

namespace EssentialEd\Core\Manager;

use EssentialEd\Core\Doctrine\PlatformEntityManagerInterface;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Manager\Traits\EntityManagerAware;
use EssentialEd\Core\Manager\Traits\LoggerAware;
use EssentialEd\Core\Repository\Platform\LessonPlanCourseLevelRepository;

/**
 * Class LessonPlanCourseLevelManager
 * @package EssentialEd\Core\Manager
 */
class LessonPlanCourseLevelManager
{
    use EntityManagerAware;
    use LoggerAware;

    /**
     * @var LessonPlanCourseLevelRepository
     */
    protected $lessonPlanCourseLevelRepository;

    /**
     * ReportJobManager constructor.
     * @param LessonPlanCourseLevelRepository $lessonPlanCourseLevelRepository
     * @param LoggerInterface $logger
     */
    public function __construct(
        LessonPlanCourseLevelRepository $lessonPlanCourseLevelRepository,
        PlatformEntityManagerInterface $entityManager,
        LoggerInterface $logger
    ) {
        $this->lessonPlanCourseLevelRepository = $lessonPlanCourseLevelRepository;
        $this->entityManager = $entityManager;
        $this->logger = $logger;
    }

    /**
     * @return LessonPlanCourseLevelRepository
     */
    public function getLessonPlanCourseLevelRepository()
    {
        return $this->lessonPlanCourseLevelRepository;
    }
}
