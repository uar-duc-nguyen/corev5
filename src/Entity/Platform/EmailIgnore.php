<?php

namespace EssentialEd\Core\Entity\Platform;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\CertEarnedInterface;
use EssentialEd\Core\Contracts\Entity\Platform\EmailIgnoreInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\UuidAware;
use EssentialEd\Core\Repository\Platform\CertEarnedRepository;
use Gedmo\Mapping\Annotation as Gedmo;

/**
 * @ORM\Table("email_ignore")
 * @ORM\Entity(repositoryClass=EmailIgnoreRepository::class)
 */
class EmailIgnore implements EmailIgnoreInterface
{
    /**
     * @var string
     *
     * @ORM\Column(name="email_address", type="string", unique=true, nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="NONE")
     */
    protected $emailAddress;

    /**
     * @var string
     *
     * @ORM\Column(name="reason", type="string")
     */
    protected $reason;

    /**
     * @var string
     *
     * @ORM\Column(name="extended_reason", type="text", length=65535)
     */
    protected $extendedReason;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="created_at", type="datetime")
     * @Gedmo\Timestampable(on="create")
     */
    protected $createdAt;

    /**
     * @return string
     */
    public function getEmailAddress()
    {
        return $this->emailAddress;
    }

    /**
     * @param string $emailAddress
     * @return EmailIgnore
     */
    public function setEmailAddress($emailAddress)
    {
        $this->emailAddress = $emailAddress;
        return $this;
    }

    /**
     * @return string
     */
    public function getReason()
    {
        return $this->reason;
    }

    /**
     * @param string $reason
     * @return EmailIgnore
     */
    public function setReason($reason)
    {
        $this->reason = $reason;
        return $this;
    }

    /**
     * @return string
     */
    public function getExtendedReason()
    {
        return $this->extendedReason;
    }

    /**
     * @param string $extendedReason
     * @return EmailIgnore
     */
    public function setExtendedReason($extendedReason)
    {
        $this->extendedReason = $extendedReason;
        return $this;
    }

    /**
     * @return \DateTime
     */
    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    /**
     * @param \DateTime $createdAt
     * @return EmailIgnore
     */
    public function setCreatedAt($createdAt)
    {
        $this->createdAt = $createdAt;
        return $this;
    }
}
