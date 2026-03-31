<?php

namespace EssentialEd\Core\Mail;

use EssentialEd\Core\Repository\Platform\EmailIgnoreDomainRepository;
use EssentialEd\Core\Repository\Platform\EmailIgnoreRepository;

class EmailChecker
{
    /**
     * @var EmailIgnoreRepository
     */
    protected $emailIgnoreRepository;

    /**
     * @var EmailIgnoreDomainRepository
     */
    protected $emailIgnoreDomainRepository;

    public function __construct(
        EmailIgnoreRepository $emailIgnoreRepository,
        EmailIgnoreDomainRepository $emailIgnoreDomainRepository
    )
    {
        $this->emailIgnoreRepository = $emailIgnoreRepository;
        $this->emailIgnoreDomainRepository = $emailIgnoreDomainRepository;
    }

    public function isIgnored($emailAddress)
    {
        $ignoredEmailAddress = $this->emailIgnoreRepository->getByEmailAddress($emailAddress);

        if (!is_null($ignoredEmailAddress)) {
            return true;
        }

        $domainName = substr($emailAddress, strpos($emailAddress, '@') + 1);

        $ignoredDomainName = $this->emailIgnoreDomainRepository->getByDomainName($domainName);

        if (!is_null($ignoredDomainName)) {
            return true;
        }

        return false;
    }
}
