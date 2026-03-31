<?php

namespace EssentialEd\Core\Contracts\Repository\Platform;

interface EmailIgnoreRepositoryInterface
{
    public function getByEmailAddress($emailAddress);
}
