<?php

namespace spec\EssentialEd\Core\Entity\Payment;

use EssentialEd\Core\Entity\Payment\UserEnrollment;
use EssentialEd\Core\Entity\Payment\UserEnrollmentInterface;
use PhpSpec\ObjectBehavior;
use Prophecy\Argument;

class UserEnrollmentSpec extends ObjectBehavior
{
    public function it_is_initializable()
    {
        $this->shouldHaveType(UserEnrollment::class);
        $this->shouldBeAnInstanceOf(UserEnrollmentInterface::class);
    }

    public function it_should_throw_exception_if_invalid_value_is_set()
    {
        $this->shouldThrow('\Exception')->during('setUserId', ['a']);
        $this->shouldThrow('\Exception')->during('setUserId', [0]);
        $this->shouldThrow('\Exception')->during('setBundleUuid', ['definitely-not-a-uuid']);
        $this->shouldThrow('\Exception')->during('setBundleUuid', [null]);
        $this->shouldThrow('\Exception')->during('setBasePrice', [-1]);
        $this->shouldThrow('\Exception')->during('setBasePrice', [null]);
        $this->shouldThrow('\Exception')->during('setBasePrice', ['4.2']);
        $this->shouldThrow('\Exception')->during('setDiscountAmount', [-1]);
        $this->shouldThrow('\Exception')->during('setDiscountAmount', [null]);
        $this->shouldThrow('\Exception')->during('setDiscountAmount', ['4.2']);
        $this->shouldThrow('\Exception')->during('setDiscountUuid', ['definitely-not-a-uuid']);
    }

    public function it_should_allow_valid_values_to_be_set()
    {
        $this
            ->setUserId(123)
            ->setBundleUuid('c933ab53-134e-4978-a703-d99af64926ac')
            ->setBasePrice(4)
            ->setDiscountAmount(0.25)
            ->setDiscountUuid(null)
            ->setDiscountUuid('16f30bcb-4485-4529-8b5e-bf4e50ec2ab6')
        ;

        $this->getUserId()->shouldReturn(123);
        $this->getBundleUuid()->shouldReturn('c933ab53-134e-4978-a703-d99af64926ac');
        $this->getBasePrice()->shouldReturn(4);
        $this->getDiscountAmount()->shouldReturn(0.25);
        $this->getDiscountUuid()->shouldReturn('16f30bcb-4485-4529-8b5e-bf4e50ec2ab6');
    }
}
