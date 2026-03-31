<?php

namespace spec\EssentialEd\Core\Entity\Payment;

use EssentialEd\Core\Entity\Common\PaymentGatewayInterface;
use EssentialEd\Core\Entity\Payment\UserSubscription;
use EssentialEd\Core\Entity\Payment\UserSubscriptionInterface;
use PhpSpec\ObjectBehavior;
use Prophecy\Argument;

class UserSubscriptionSpec extends ObjectBehavior
{
    public function it_is_initializable()
    {
        $this->shouldHaveType(UserSubscription::class);
        $this->shouldBeAnInstanceOf(UserSubscriptionInterface::class);
    }

    public function it_should_throw_exception_if_invalid_value_is_set()
    {
        $this->shouldThrow('\Exception')->during('setUserId', ['a']);
        $this->shouldThrow('\Exception')->during('setUserId', [0]);
        $this->shouldThrow('\Exception')->during('setGatewayType', ['foo_gateway']);
        $this->shouldThrow('\Exception')->during('setGatewayType', [null]);
        $this->shouldThrow('\Exception')->during('setPaymentIdentifierType', ['bitcoin']);
        $this->shouldThrow('\Exception')->during('setPaymentIdentifierType', [null]);
        $this->shouldThrow('\Exception')->during('setEstimatedTax', [-1]);
        $this->shouldThrow('\Exception')->during('setEstimatedTax', [null]);
        $this->shouldThrow('\Exception')->during('setEstimatedTax', ['4.2']);
    }

    public function it_should_allow_valid_values_to_be_set()
    {
        $now = new \DateTime();

        $this
            ->setUserId(123)
            ->setGatewayType(PaymentGatewayInterface::GATEWAY_TYPE_STRIPE)
            ->setPaymentIdentifierType(UserSubscription::PAYMENT_IDENTIFIER_TYPE_EMAIL)
            ->setPaymentIdentifierValue('test@test.com')
            ->setEstimatedTax(4.2)
            ->setCancelledAt($now)
        ;

        $this->getUserId()->shouldReturn(123);
        $this->getGatewayType()->shouldReturn(PaymentGatewayInterface::GATEWAY_TYPE_STRIPE);
        $this->getPaymentIdentifierType()->shouldReturn(UserSubscription::PAYMENT_IDENTIFIER_TYPE_EMAIL);
        $this->getPaymentIdentifierValue()->shouldReturn('test@test.com');
        $this->getEstimatedTax()->shouldReturn(4.2);
        $this->getCancelledAt()->shouldReturn($now);
    }

    public function it_should_throw_exception_if_invalid_payment_identifier_value_is_set()
    {
        $this->setPaymentIdentifierType(UserSubscription::PAYMENT_IDENTIFIER_TYPE_EMAIL);
        $this->shouldThrow()->during('setPaymentIdentifierValue', ['1234']);

        $this->setPaymentIdentifierType(UserSubscription::PAYMENT_IDENTIFIER_TYPE_MASTERCARD);
        $this->shouldThrow()->during('setPaymentIdentifierValue', ['test@test.com']);
    }

    public function it_calculates_active_correctly()
    {
        $this->setExpiresAt(null);
        $this->isActive()->shouldBe(true);

        $this->setExpiresAt(new \DateTime('yesterday'));
        $this->isActive()->shouldBe(false);

        $this->setExpiresAt(new \DateTime('tomorrow'));
        $this->isActive()->shouldBe(true);
    }
}
