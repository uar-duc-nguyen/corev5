<?php

namespace EssentialEd\Core\Manager;

use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use EssentialEd\Core\Doctrine\PaymentEntityManagerInterface;
use EssentialEd\Core\Entity\Payment\UserPaymentInterface;
use EssentialEd\Core\Entity\Payment\UserSubscriptionInterface;
use EssentialEd\Core\Event\EventDispatcherInterface;
use EssentialEd\Core\Event\PaymentCreated as PaymentCreatedEvent;
use EssentialEd\Core\Event\PaymentUpdated as PaymentUpdatedEvent;
use EssentialEd\Core\Exception\CoreV5PaymentExistsException;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Manager\Traits\EntityManagerAware;
use EssentialEd\Core\Manager\Traits\EventDispatcherAware;
use EssentialEd\Core\Manager\Traits\LoggerAware;
use EssentialEd\Core\Repository\Platform\UserRepository;
use EssentialEd\Core\Repository\Payment\UserPaymentRepository;
use EssentialEd\Core\Validator\PaymentValidator;

/**
 * Class UserPaymentManager
 * @package EssentialEd\Core\Manager
 */
class UserPaymentManager implements UserPaymentManagerInterface
{
    use EntityManagerAware;
    use EventDispatcherAware;
    use LoggerAware;

    /**
     * @var UserPaymentRepository
     */
    protected $userPaymentRepository;

    /**
     * @var UserRepository
     */
    protected $userRepository;

    /**
     * @var PaymentValidator
     */
    protected $validator;

    public function __construct(
        UserPaymentRepository $userPaymentRepository,
        UserRepository $userRepository,
        PaymentValidator $validator,
        PaymentEntityManagerInterface $entityManager,
        EventDispatcherInterface $eventDispatcher,
        LoggerInterface $logger
    ) {
        $this->userRepository = $userRepository;
        $this->userPaymentRepository = $userPaymentRepository;
        $this->validator = $validator;
        $this->entityManager = $entityManager;
        $this->eventDispatcher = $eventDispatcher;
        $this->logger = $logger;
    }


    /**
     * Handles the case when a payment already exists
     */
    private function handlePaymentExists($userPayment): void
    {
        $this->getEntityManager()->rollback();
        $this->getLogger()->warning('The UserPayment entry already exists', (array)$userPayment);
    }

    /**
     * Handles payment creation errors
     *
     * @throws \Exception
     */
    private function handlePaymentError(\Exception $e, $userPayment): void
    {
        $this->getEntityManager()->rollback();
        $this->getLogger()->error('Payment creation failed: ' . $e->getMessage(), [
            'payment' => (array)$userPayment,
            'exception' => $e->getTraceAsString()
        ]);
    }

    /**
     * @throws CoreV5PaymentExistsException
     */
    public function create(array $input, array $context = [])
    {
        $this->getEntityManager()->beginTransaction();

        $userPayment = null;

        try {
            if (!is_null($input['gateway_transaction_id']) && $this->getUserPaymentRepository()->findOneBy(['gatewayTransactionId' => $input['gateway_transaction_id']])) {
                throw new CoreV5PaymentExistsException('UserPayment with gateway transaction id ' . $input['gateway_transaction_id'] . ' already exists');
            }

            $userPayment = $this->getUserPaymentRepository()->create($input);

            if (!$this->getValidator()->validate($userPayment)) {
                $this->getLogger()->error('Invalid payment data', [
                    'input' => $input,
                ]);
                throw new \Exception('Input data is not valid');
            }

            if (
                empty($userPayment->getServicePeriodEnd())
                && $userPayment->getSubscription() instanceof UserSubscriptionInterface
            ) {
                $userPayment->setServicePeriodEnd($userPayment->getSubscription()->getExpiresAt());
            }

            $this->getEntityManager()->persist($userPayment);
            $this->getEntityManager()->flush();

            $this->getEntityManager()->getConnection()->commit();

        } catch (UniqueConstraintViolationException | CoreV5PaymentExistsException $e) {
            $this->handlePaymentExists($userPayment);
            return $userPayment;
        } catch (\Exception $e) {
            $this->handlePaymentError($e, $userPayment);
            throw $e;
        }

        $this->getEventDispatcher()->dispatch(new PaymentCreatedEvent($userPayment, $context));

        $this->getLogger()->info('Payment created', (array)$userPayment);

        return $userPayment;
    }

    public function update(UserPaymentInterface $payment, $context = [])
    {
        $this->getEntityManager()->persist($payment);
        $this->getEntityManager()->flush();

        $this->getEventDispatcher()->dispatch(new PaymentUpdatedEvent($payment, $context));

        $this->getLogger()->info('Payment updated', (array)$payment);

        return $payment;
    }

    public function getUserPaymentRepository()
    {
        return $this->userPaymentRepository;
    }

    /**
     * @return UserRepository
     */
    public function getUserRepository()
    {
        return $this->userRepository;
    }

    /**
     * @param UserRepository $userRepository
     * @return UserPaymentManager
     */
    public function setUserRepository($userRepository)
    {
        $this->userRepository = $userRepository;
        return $this;
    }

    /**
     * @return PaymentValidator
     */
    public function getValidator()
    {
        return $this->validator;
    }

    /**
     * @param PaymentValidator $validator
     * @return UserPaymentManager
     */
    public function setValidator($validator)
    {
        $this->validator = $validator;
        return $this;
    }

    private function validateUserPaymentAttributes($attributes)
    {
        if (empty($attributes['user_id']) || !$this->userRepository->find($attributes['user_id'])) {
            return false;
        }

        return true;
    }
}
