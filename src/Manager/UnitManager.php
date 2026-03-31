<?php

namespace EssentialEd\Core\Manager;

use EssentialEd\Core\Doctrine\PlatformEntityManagerInterface;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Manager\Traits\EntityManagerAware;
use EssentialEd\Core\Manager\Traits\LoggerAware;
use EssentialEd\Core\Repository\Platform\UnitRepository;

/**
 * Class UnitManager
 * @package EssentialEd\Core\Manager
 */
class UnitManager
{
    use EntityManagerAware;
    use LoggerAware;

    /**
     * @var UnitRepository
     */
    protected $unitRepository;

    /**
     * ReportJobManager constructor.
     * @param UnitRepository $unitRepository
     * @param LoggerInterface $logger
     */
    public function __construct(
        UnitRepository $unitRepository,
        PlatformEntityManagerInterface $entityManager,
        LoggerInterface $logger
    ) {
        $this->unitRepository = $unitRepository;
        $this->entityManager = $entityManager;
        $this->logger = $logger;
    }

    /**
     * @return UnitRepository
     */
    public function getUnitRepository()
    {
        return $this->unitRepository;
    }
}
