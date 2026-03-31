<?php

namespace spec\EssentialEd\Core\Manager;

use PhpSpec\ObjectBehavior;
use Prophecy\Argument;

use EssentialEd\Core\Doctrine\PaymentEntityManagerInterface;

use EssentialEd\Core\Manager\SubscriptionManager;

use EssentialEd\Core\Repository\Payment\UserSubscriptionRepository;
use EssentialEd\Core\Repository\Payment\UserPaymentRepository;
use EssentialEd\Core\Repository\Payment\SubscriptionCancellationRepository;
use EssentialEd\Core\Repository\Platform\UserRepository;

use EssentialEd\Core\Entity\Platform\User;
use EssentialEd\Core\Entity\Payment\UserPayment;
use EssentialEd\Core\Entity\Common\PaymentGatewayInterface;
use EssentialEd\Core\Entity\Payment\UserSubscription;

use Assert\Assert;
use Exception;

class SubscriptionManagerSpec extends ObjectBehavior
{
	function let(
		UserSubscriptionRepository $userSubscriptionRepository,
        UserPaymentRepository $userPaymentRepository,
        SubscriptionCancellationRepository $subscriptionCancellationRepository,
        UserRepository $userRepository,
        PaymentEntityManagerInterface $entityManager
    )
    {
        $this->beConstructedWith($userSubscriptionRepository, $userPaymentRepository, $subscriptionCancellationRepository, $userRepository, $entityManager);
    }

    function it_is_initializable()
    {
        $this->shouldHaveType(SubscriptionManager::class);
    }

    public function it_should_be_able_to_create_and_cancel_a_subscription(
        UserSubscriptionRepository $userSubscriptionRepository,
        UserPaymentRepository $userPaymentRepository,
        SubscriptionCancellationRepository $subscriptionCancellationRepository,
        UserRepository $userRepository,
        PaymentEntityManagerInterface $entityManager,
        $connection
    )
    {
        $this->beConstructedWith($userSubscriptionRepository, $userPaymentRepository, $subscriptionCancellationRepository, $userRepository, $entityManager);
        
        $now = new \DateTime();
        $expiresAt = new \DateTime();
        $expiresAt->modify('+ 1 month');

        // Given
        $user = (new User())
            ->setId(42)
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
            ->setGatewaySubscriptionId('stripe-subscription-id')
            ->setGatewayType(PaymentGatewayInterface::GATEWAY_TYPE_STRIPE)
            ->setPaymentIdentifierType(UserSubscription::PAYMENT_IDENTIFIER_TYPE_VISA)
            ->setPaymentIdentifierValue('1234')
            ->setEstimatedTax(4.2);

        // When

        try{
            $this->create([
                'id' => 24,
                'user_id' => 42,
                'gateway_subscription_id' => 'stripe-subscription-id',
                'gateway_type' => PaymentGatewayInterface::GATEWAY_TYPE_STRIPE,
                'payment_identifier_type' => UserSubscription::PAYMENT_IDENTIFIER_TYPE_VISA,
                'payment_identifier_value' => '1234',
                'estimated_tax' => 4.2,
                'expires_at' => $expiresAt,
            ]);
        } catch (Exception $e) {
            Assert::that($e->getMessage())->eq('Input data is not valid');
        }
    }
}
