<?php

namespace EssentialEd\Core\Manager;

use EssentialEd\Core\Contracts\Manager\UserEnrollmentHistoryManagerInterface;
use EssentialEd\Core\Doctrine\PlatformEntityManagerInterface;
use EssentialEd\Core\Event\EventDispatcherInterface;
use EssentialEd\Core\Event\UserEnrollmentHistoryCreated;
use EssentialEd\Core\Exception\CoreV5Exception;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Manager\Traits\EntityManagerAware;
use EssentialEd\Core\Manager\Traits\EventDispatcherAware;
use EssentialEd\Core\Manager\Traits\LoggerAware;
use EssentialEd\Core\Repository\Payment\BundleRepository;
use EssentialEd\Core\Repository\Payment\UserEnrollmentRepository;
use EssentialEd\Core\Repository\Platform\UserEnrollmentHistoryRepository;
use EssentialEd\Core\Repository\Platform\UserRepository;

class UserEnrollmentHistoryManager implements UserEnrollmentHistoryManagerInterface
{
    use EntityManagerAware;
    use EventDispatcherAware;
    use LoggerAware;

    /** @var \EssentialEd\Core\Repository\Platform\UserEnrollmentHistoryRepository */
    protected $userEnrollmentHistoryRepository;

    /** @var UserRepository */
    protected $userRepository;

    /** @var UserEnrollmentRepository */
    protected $userEnrollmentRepository;

    /** @var BundleRepository */
    protected $bundleRepository;

    public function __construct(
        UserEnrollmentHistoryRepository $userEnrollmentHistoryRepository,
        UserRepository $userRepository,
        UserEnrollmentRepository $userEnrollmentRepository,
        BundleRepository $bundleRepository,
        PlatformEntityManagerInterface $entityManager,
        EventDispatcherInterface $eventDispatcher,
        LoggerInterface $logger
    )
    {
        $this->userEnrollmentHistoryRepository = $userEnrollmentHistoryRepository;
        $this->userRepository = $userRepository;
        $this->userEnrollmentRepository = $userEnrollmentRepository;
        $this->bundleRepository = $bundleRepository;
        $this->entityManager = $entityManager;
        $this->eventDispatcher = $eventDispatcher;
        $this->logger = $logger;
    }

    /**
     * @param  array  $input
     * @return \EssentialEd\Core\Contracts\Entity\Platform\UserEnrollmentHistoryInterface
     * @throws CoreV5Exception
     * @throws \Doctrine\DBAL\ConnectionException
     * @throws \Exception
     */
    public function create(array $input)
    {
        $this->getEntityManager()->beginTransaction();

        try {
            $userEnrollmentHistory = $this->getUserEnrollmentHistoryRepository()->create($this->_processInputData($input));

            $this->getEntityManager()->persistAndFlush($userEnrollmentHistory);

            $this->getEntityManager()->commit();
        } catch (\Exception $e) {
            $this->getEntityManager()->rollBack();
            $this->getLogger()->error('Enrollment creation failed', (array)$input);
            $this->getLogger()->error($e->getMessage(), $e->getTrace());
            throw $e;
        }

        $this->getEventDispatcher()->dispatch(new UserEnrollmentHistoryCreated($userEnrollmentHistory));

        $this->getLogger()->info('Enrollment History created', (array)$userEnrollmentHistory);

        return $userEnrollmentHistory;
    }

    /**
     * @param $input
     * @return array
     */
    protected function _processInputData($input)
    {
        if(isset($input['bundleUuid'])) {
            $bundle = $this->getBundleRepository()->getByUuid($input['bundleUuid']);
            if(count($bundle) > 0) {
                $input['bundleId'] = $bundle[0]->getId();
                unset($input['bundleUuid']);
            }
        }

        return $input;
    }

    /**
     * @return \EssentialEd\Core\Repository\Platform\UserEnrollmentHistoryRepository
     */
    public function getUserEnrollmentHistoryRepository()
    {
        return $this->userEnrollmentHistoryRepository;
    }

    /**
     * @return \EssentialEd\Core\Repository\Platform\UserRepository
     */
    public function getUserRepository()
    {
        return $this->userRepository;
    }

    /**
     * @return \EssentialEd\Core\Repository\Payment\UserEnrollmentRepository
     */
    public function getUserEnrollmentRepository()
    {
        return $this->userEnrollmentRepository;
    }

    /**
     * @return \EssentialEd\Core\Repository\Payment\BundleRepository
     */
    public function getBundleRepository()
    {
        return $this->bundleRepository;
    }
}