<?php

namespace EssentialEd\Core\Manager;

use EssentialEd\Core\Doctrine\PlatformEntityManagerInterface;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Manager\Traits\EntityManagerAware;
use EssentialEd\Core\Manager\Traits\LoggerAware;
use EssentialEd\Core\Repository\Platform\ProductRepository;

/**
 * Class ProductManager
 * @package EssentialEd\Core\Manager
 */
class ProductManager
{
    use EntityManagerAware;
    use LoggerAware;

    /**
     * @var ProductRepository
     */
    protected $ProductRepository;

    /**
     * ReportJobManager constructor.
     * @param ProductRepository $ProductRepository
     * @param LoggerInterface $logger
     */
    public function __construct(
        ProductRepository $ProductRepository,
        PlatformEntityManagerInterface $entityManager,
        LoggerInterface $logger
    ) {
        $this->ProductRepository = $ProductRepository;
        $this->entityManager = $entityManager;
        $this->logger = $logger;
    }

    /**
     * @return ProductRepository
     */
    public function getProductRepository()
    {
        return $this->ProductRepository;
    }
}
