<?php

namespace spec\EssentialEd\Core\Entity\Platform;

use EssentialEd\Core\Entity\Platform\User;
use EssentialEd\Core\Entity\Platform\UserInterface;
use PhpSpec\ObjectBehavior;

class UserSpec extends ObjectBehavior
{
    public function it_is_initializable()
    {
        $this->shouldHaveType(User::class);
        $this->shouldBeAnInstanceOf(UserInterface::class);
    }

    public function it_should_throw_exception_if_invalid_value_is_set()
    {
        $this->shouldThrow('\Exception')->during('setUuid', ['definitely-not-a-uuid']);
        $this->shouldThrow('\Exception')->during('setUuid', [null]);
        $this->shouldThrow('\Exception')->during('setActive', ['a']);
        $this->shouldThrow('\Exception')->during('setActive', [0]);
        $this->shouldThrow('\Exception')->during('setUserTypeId', [999]);
        $this->shouldThrow('\Exception')->during('setUserTypeId', ['a']);
        $this->shouldThrow('\Exception')->during('setDistrictId', ['999']);
        $this->shouldThrow('\Exception')->during('setDistrictId', [0]);
        $this->shouldThrow('\Exception')->during('setSchoolId', ['999']);
        $this->shouldThrow('\Exception')->during('setSchoolId', [0]);
        $this->shouldThrow('\Exception')->during('setFirstName', [999]);
        $this->shouldThrow('\Exception')->during('setLastName', [999]);
        $this->shouldThrow('\Exception')->during('setUsername', [0]);
        $this->shouldThrow('\Exception')->during('setEmail', [0]);
        $this->shouldThrow('\Exception')->during('setPassword', [0]);
    }

    public function it_should_allow_valid_values_to_be_set()
    {
        $this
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
            ->setPassword('testpassword')
        ;

        $this->getUuid()->shouldReturn('c933ab53-134e-4978-a703-d99af64926ac');
        $this->isActive()->shouldReturn(true);
        $this->getUserTypeId()->shouldReturn(User::USER_TYPE_ID_STUDENT);
        $this->getDistrictId()->shouldReturn(1);
        $this->getSchoolId()->shouldReturn(2);
        $this->getFirstName()->shouldReturn('Jon');
        $this->getLastName()->shouldReturn('Does');
        $this->getUsername()->shouldReturn('testuser');
        $this->getEmail()->shouldReturn('testuser@example.com');
        $this->getPassword()->shouldReturn('testpassword');
    }
}
