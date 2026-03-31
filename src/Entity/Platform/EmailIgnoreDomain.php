<?php

namespace EssentialEd\Core\Entity\Platform;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\CertEarnedInterface;
use EssentialEd\Core\Contracts\Entity\Platform\EmailIgnoreDomainInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\UuidAware;
use EssentialEd\Core\Repository\Platform\CertEarnedRepository;
use Gedmo\Mapping\Annotation as Gedmo;

/**
 * @ORM\Table("email_ignore_domain")
 * @ORM\Entity(repositoryClass=EmailIgnoreDomainRepository::class)
 */
class EmailIgnoreDomain implements EmailIgnoreDomainInterface
{
    /**
     * @var string
     *
     * @ORM\Column(name="domain_name", type="string", unique=true, nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="NONE")
     */
    protected $domainName;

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
    public function getDomainName()
    {
        return $this->domainName;
    }

    /**
     * @param string $domainName
     * @return EmailIgnoreDomain
     */
    public function setDomainName($domainName)
    {
        $this->domainName = $domainName;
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
