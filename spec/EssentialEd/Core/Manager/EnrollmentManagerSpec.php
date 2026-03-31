<?php

namespace spec\EssentialEd\Core\Manager;

use Doctrine\DBAL\Connection;
use EssentialEd\Core\Doctrine\PaymentEntityManagerInterface;
use EssentialEd\Core\Entity\Common\PaymentGatewayInterface;
use EssentialEd\Core\Entity\Payment\UserEnrollment;
use EssentialEd\Core\Entity\Payment\UserPayment;
use EssentialEd\Core\Entity\Payment\UserSubscription;
use EssentialEd\Core\Entity\Platform\User;
use EssentialEd\Core\Event\EnrollmentCreated;
use EssentialEd\Core\Manager\EnrollmentManager;
use EssentialEd\Core\Manager\SubscriptionManager;
use EssentialEd\Core\Repository\Payment\UserEnrollmentRepository;
use EssentialEd\Core\Repository\Platform\UserRepository;
use PhpSpec\ObjectBehavior;
use Prophecy\Argument;
use EssentialEd\Core\Log\LoggerInterface;
use EssentialEd\Core\Event\EventDispatcherInterface;

class EnrollmentManagerSpec extends ObjectBehavior
{
    function let(
        SubscriptionManager $subscriptionManager,
        UserEnrollmentRepository $enrollmentRepository,
        UserRepository $userRepository,
        PaymentEntityManagerInterface $entityManager,
        EventDispatcherInterface $eventDispatcher,
        LoggerInterface $logger
    )
    {
        $this->beConstructedWith($subscriptionManager, $enrollmentRepository, $userRepository, $entityManager, $eventDispatcher, $logger);
    }

    public function it_is_initializable()
    {
        $this->shouldHaveType(EnrollmentManager::class);
    }

    public function it_should_be_able_to_create_an_enrollment(
        SubscriptionManager $subscriptionManager,
        UserEnrollmentRepository $enrollmentRepository,
        UserRepository $userRepository,
        PaymentEntityManagerInterface $entityManager,
        EventDispatcherInterface $eventDispatcher,
        LoggerInterface $logger,
        $connection
    )
    {
        $this->beConstructedWith($subscriptionManager, $enrollmentRepository, $userRepository, $entityManager, $eventDispatcher, $logger);

        $now = new \DateTime();

        // Given
        $user = (new User())
            ->setUuid('c933ab53-134e-4978-a703-d99af64926ac')
            ->setActive(true)
            ->setUserTypeId(User::USER_TYPE_ID_STUDENT)
            ->setDistrictId(null)
            ->setDistrictId(1)
            ->setSchoolId(null)
            ->setSchoolId(2)
            ->setFirstName('Jon')
            ->setLastName('Does')
            ->setUsername('testuser')
            ->setEmail('testuser@example.com')
            ->setPassword('testpassword');

        $payment = (new UserPayment())
            ->setUserId(42)
            ->setGatewayType(PaymentGatewayInterface::GATEWAY_TYPE_STRIPE)
            ->setGatewayTransactionId('stripe-tx-id')
            ->setPaidAt($now)
            ->setTaxAmount(0.25)
            ->setBillingZipCode('12345');

        $subscription = (new UserSubscription())
            ->setUserId(42)
            ->setGatewayType(PaymentGatewayInterface::GATEWAY_TYPE_STRIPE)
            ->setPaymentIdentifierType(UserSubscription::PAYMENT_IDENTIFIER_TYPE_EMAIL)
            ->setPaymentIdentifierValue('test@test.com')
            ->setEstimatedTax(4.2);

        $enrollment = (new UserEnrollment())
            ->setId(24)
            ->setUserId(42)
            ->setBundleUuid('c933ab53-134e-4978-a703-d99af64926ac')
            ->setBasePrice(12.5)
            ->setSubscription($subscription);


        $enrollmentCreatedEvent = new EnrollmentCreated($enrollment);

        $userRepository->find(42)->willReturn($user);

        $enrollmentRepository->find(24)->willReturn($enrollment);


        $connection->beADoubleOf(Connection::class);
        $entityManager->getConnection()->willReturn($connection);
        $entityManager->commit()->willReturn(null);
        $entityManager->beginTransaction()->willReturn(null);
        $enrollmentRepository->create(Argument::type('array'))->willReturn($enrollment);
        $eventDispatcher->dispatch(Argument::any())->willReturn($enrollmentCreatedEvent);

        // When
        $this->create([
            'id' => 24,
            'userId' => 42,
            'bundleUuid' => 'c933ab53-134e-4978-a703-d99af64926ac',
            'basePrice' => 12.5,
            'subscription' => $subscription,
        ])->shouldReturn($enrollment);

        // Then
        $enrollmentRepository->create(Argument::type('array'))->shouldHaveBeenCalledOnce();
        $eventDispatcher->dispatch($enrollmentCreatedEvent)->shouldHaveBeenCalledOnce();
        $entityManager->persistAndFlush($enrollment)->shouldHaveBeenCalledOnce();
        $logger->info(Argument::type('string'), Argument::type('array'))->shouldHaveBeenCalledTimes(1);
    }
}
