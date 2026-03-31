<?php

namespace EssentialEd\Core\Manager;

use EssentialEd\Core\Doctrine\PlatformEntityManagerInterface;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Manager\Traits\EntityManagerAware;
use EssentialEd\Core\Manager\Traits\LoggerAware;
use EssentialEd\Core\Repository\Platform\CertEarnedRepository;

/**
 * Class CertEarnedManager
 * @package EssentialEd\Core\Manager
 */
class CertEarnedManager
{
    use EntityManagerAware;
    use LoggerAware;

    /**
     * @var CertEarnedRepository
     */
    protected $CertEarnedRepository;

    /**
     * ReportJobManager constructor.
     * @param CertEarnedRepository $CertEarnedRepository
     * @param LoggerInterface $logger
     */
    public function __construct(
        CertEarnedRepository $CertEarnedRepository,
        PlatformEntityManagerInterface $entityManager,
        LoggerInterface $logger
    ) {
        $this->CertEarnedRepository = $CertEarnedRepository;
        $this->entityManager = $entityManager;
        $this->logger = $logger;
    }

    /**
     * @return CertEarnedRepository
     */
    public function getCertEarnedRepository()
    {
        return $this->CertEarnedRepository;
    }
}