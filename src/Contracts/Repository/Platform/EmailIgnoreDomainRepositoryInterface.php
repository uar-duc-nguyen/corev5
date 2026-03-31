<?php

namespace EssentialEd\Core\Contracts\Repository\Platform;

interface EmailIgnoreDomainRepositoryInterface
{
    public function getByDomainName($domainName);
}
