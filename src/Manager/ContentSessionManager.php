<?php

namespace EssentialEd\Core\Manager;

use EssentialEd\Core\Doctrine\PlatformEntityManagerInterface;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Manager\Traits\EntityManagerAware;
use EssentialEd\Core\Manager\Traits\LoggerAware;
use EssentialEd\Core\Repository\Platform\ContentSessionRepository;

/**
 * Class ContentSessionManager
 * @package EssentialEd\Core\Manager
 */
class ContentSessionManager
{
    use EntityManagerAware;
    use LoggerAware;

    /**
     * @var ContentSessionRepository
     */
    protected $ContentSessionRepository;

    /**
     * ReportJobManager constructor.
     * @param ContentSessionRepository $ContentSessionRepository
     * @param LoggerInterface $logger
     */
    public function __construct(
        ContentSessionRepository $ContentSessionRepository,
        PlatformEntityManagerInterface $entityManager,
        LoggerInterface $logger
    ) {
        $this->ContentSessionRepository = $ContentSessionRepository;
        $this->entityManager = $entityManager;
        $this->logger = $logger;
    }

    /**
     * @return ContentSessionRepository
     */
    public function getContentSessionRepository()
    {
        return $this->ContentSessionRepository;
    }
}