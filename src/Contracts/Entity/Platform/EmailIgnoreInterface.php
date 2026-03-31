<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface EmailIgnoreInterface
{
    /**
     * @return string
     */
    public function getEmailAddress();

    /**
     * @param  string  $domainName
     * @return self
     */
    public function setEmailAddress($emailAddress);

    /**
     * @return string
     */
    public function getReason();

    /**
     * @return string
     */
    public function setReason($reason);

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
