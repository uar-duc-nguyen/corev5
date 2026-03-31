<?php

namespace EssentialEd\Core\Manager;

use EssentialEd\Core\Doctrine\PlatformEntityManagerInterface;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Manager\Traits\EntityManagerAware;
use EssentialEd\Core\Manager\Traits\LoggerAware;
use EssentialEd\Core\Repository\Platform\LessonPlanUnitRepository;

/**
 * Class LessonPlanUnitManager
 * @package EssentialEd\Core\Manager
 */
class LessonPlanUnitManager
{
    use EntityManagerAware;
    use LoggerAware;

    /**
     * @var LessonPlanUnitRepository
     */
    protected $lessonPlanUnitRepository;

    /**
     * ReportJobManager constructor.
     * @param LessonPlanUnitRepository $lessonPlanUnitRepository
     * @param LoggerInterface $logger
     */
    public function __construct(
        LessonPlanUnitRepository $lessonPlanUnitRepository,
        PlatformEntityManagerInterface $entityManager,
        LoggerInterface $logger
    ) {
        $this->lessonPlanUnitRepository = $lessonPlanUnitRepository;
        $this->entityManager = $entityManager;
        $this->logger = $logger;
    }

    /**
     * @return LessonPlanUnitRepository
     */
    public function getUnitRepository()
    {
        return $this->lessonPlanUnitRepository;
    }
}
