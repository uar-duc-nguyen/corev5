<?php

namespace EssentialEd\Core\Contracts\Repository\Platform;

interface CertEarnedRepositoryInterface
{
    /**
     * @param int $userId 
     * @param int $notificationCategoryId 
     * @return CertEarnedInterface 
     */
    public function getByUsersAndCert($usersId, $certId);
}
