<?php

namespace EssentialEd\Core\Manager;

use EssentialEd\Core\Doctrine\PlatformEntityManagerInterface;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Manager\Traits\EntityManagerAware;
use EssentialEd\Core\Manager\Traits\LoggerAware;
use EssentialEd\Core\Repository\Platform\LessonPlanUnitContentItemRepository;

/**
 * Class LessonPlanUnitContentItemManager
 * @package EssentialEd\Core\Manager
 */
class LessonPlanUnitContentItemManager
{
    use EntityManagerAware;
    use LoggerAware;

    /**
     * @var LessonPlanUnitContentItemRepository
     */
    protected $LessonPlanUnitContentItemRepository;

    /**
     * ReportJobManager constructor.
     * @param LessonPlanUnitContentItemRepository $LessonPlanUnitContentItemRepository
     * @param LoggerInterface $logger
     */
    public function __construct(
        LessonPlanUnitContentItemRepository $LessonPlanUnitContentItemRepository,
        PlatformEntityManagerInterface $entityManager,
        LoggerInterface $logger
    ) {
        $this->LessonPlanUnitContentItemRepository = $LessonPlanUnitContentItemRepository;
        $this->entityManager = $entityManager;
        $this->logger = $logger;
    }

    /**
     * @return LessonPlanUnitContentItemRepository
     */
    public function getUnitRepository()
    {
        return $this->LessonPlanUnitContentItemRepository;
    }
}
