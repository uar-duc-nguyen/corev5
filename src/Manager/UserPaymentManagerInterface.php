<?php

namespace EssentialEd\Core\Manager;

interface UserPaymentManagerInterface
{
    public function create(array $input, array $context = []);
}
