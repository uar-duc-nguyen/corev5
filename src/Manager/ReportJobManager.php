<?php

namespace EssentialEd\Core\Manager;

use EssentialEd\Core\Contracts\Entity\Platform\ReportJobInterface;
use EssentialEd\Core\Doctrine\PlatformEntityManagerInterface;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Manager\Traits\EntityManagerAware;
use EssentialEd\Core\Manager\Traits\LoggerAware;
use EssentialEd\Core\Repository\Platform\ReportJobRepository;


/**
 * Class ReportJobManager
 * @package EssentialEd\Core\Manager
 */
class ReportJobManager implements ReportJobManagerInterface
{
    use EntityManagerAware;
    use LoggerAware;

    /**
     * @var ReportJobRepository
     */
    protected $reportJobRepository;

    /**
     * ReportJobManager constructor.
     * @param ReportJobRepository $reportJobRepository
     * @param LoggerInterface $logger
     */
    public function __construct(
        ReportJobRepository $reportJobRepository,
        PlatformEntityManagerInterface $entityManager,
        LoggerInterface $logger
    ) {
        $this->reportJobRepository = $reportJobRepository;
        $this->entityManager = $entityManager;
        $this->logger = $logger;
    }

    /**
     * @param array $input
     * @return mixed
     * @throws \Exception
     */
    public function create(array $input)
    {
        $this->getEntityManager()->beginTransaction();

        $reportJob = null;

        try {
            $reportJob = $this->getReportJobRepository()->create($input);
            $this->getEntityManager()->persistAndFlush($reportJob);

            $this->getEntityManager()->commit();
        } catch (\Exception $e) {
            $this->getEntityManager()->rollBack();
            $this->getLogger()->error('Report Job creation failed', (array)$reportJob);
            throw $e;
        }

        return $reportJob;
    }

    /**
     * @param ReportJobInterface $reportJob
     * @param $context
     * @return ReportJobInterface
     */
    public function update(ReportJobInterface $reportJob, $context = [])
    {
        $reportJob->setUpdatedAt(new \DateTime('now'));
        $this->getEntityManager()->persist($reportJob);
        $this->getEntityManager()->flush();
        
        return $reportJob;
    }

    /**
     * @param ReportJobInterface $reportJob
     * @param $context
     * @return void
     */
    public function delete(ReportJobInterface $reportJob, $context = [])
    {
        $this->getEntityManager()->remove($reportJob);
        $this->getEntityManager()->flush();
    }

    /**
     * @return ReportJobRepository
     */
    public function getReportJobRepository()
    {
        return $this->reportJobRepository;
    }
}
