<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface EmailIgnoreDomainInterface
{
    /**
     * @return string
     */
    public function getDomainName();

    /**
     * @param  string  $domainName
     * @return self
     */
    public function setDomainName($domainName);

    /**
     * @return string
     */
    public function getExtendedReason();

    /**
     * @return string
     */
    public function setExtendedReason($extendedReason);

    /**
     * @return \DateTime
     */
    public function getCreatedAt();
}
