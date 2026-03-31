<?php

namespace spec\EssentialEd\Core\Entity\Payment;

use EssentialEd\Core\Entity\Common\PaymentGatewayInterface;
use EssentialEd\Core\Entity\Payment\UserEnrollment;
use EssentialEd\Core\Entity\Payment\UserPayment;
use EssentialEd\Core\Entity\Payment\UserPaymentInterface;
use EssentialEd\Core\Entity\Payment\UserSubscription;
use PhpSpec\ObjectBehavior;
use Prophecy\Argument;

class UserPaymentSpec extends ObjectBehavior
{
    public function it_is_initializable()
    {
        $this->shouldHaveType(UserPayment::class);
        $this->shouldBeAnInstanceOf(UserPaymentInterface::class);
    }

    public function it_should_throw_exception_if_invalid_value_is_set()
    {
        $this->shouldThrow('\Exception')->during('setUserId', ['a']);
        $this->shouldThrow('\Exception')->during('setUserId', [0]);
        $this->shouldThrow('\Exception')->during('setGatewayType', ['foo_gateway']);
        $this->shouldThrow('\Exception')->during('setGatewayType', [null]);
        $this->shouldThrow('\Exception')->during('setGatewayTransactionId', [12]);
        $this->shouldThrow('\Exception')->during('setBillingZipCode', ['12']);
        $this->shouldThrow('\Exception')->during('setBillingZipCode', ['123456']);
        $this->shouldThrow('\Exception')->during('setBillingZipCode', ['1234a']);
    }

    public function it_should_allow_valid_values_to_be_set()
    {
        $now = new \DateTime();

        $this
            ->setUserId(123)
            ->setGatewayType(PaymentGatewayInterface::GATEWAY_TYPE_STRIPE)
            ->setGatewayTransactionId('stripe-tx-id')
            ->setPaidAt($now)
            ->setTaxAmount(0.25)
            ->setBillingZipCode('12345')
        ;

        $this->getUserId()->shouldReturn(123);
        $this->getGatewayType()->shouldReturn(PaymentGatewayInterface::GATEWAY_TYPE_STRIPE);
        $this->getGatewayTransactionId()->shouldReturn('stripe-tx-id');
        $this->getPaidAt()->shouldReturn($now);
        $this->getTaxAmount()->shouldReturn(0.25);
        $this->getBillingZipCode()->shouldReturn('12345');

        $subscription = new UserSubscription();
        $this->setSubscription($subscription)->getSubscription()->shouldReturn($subscription);

        $enrollment = new UserEnrollment();
        $this->setEnrollment($enrollment)->getEnrollment()->shouldReturn($enrollment);
    }
}
