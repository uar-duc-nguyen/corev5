<?php

namespace EssentialEd\Core\Entity\Platform;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\CertEarnedInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\UuidAware;
use EssentialEd\Core\Repository\Platform\CertEarnedRepository;

/**
 * @ORM\Table("cert_earned")
 * @ORM\Entity(repositoryClass=CertEarnedRepository::class)
 */
class CertEarned implements CertEarnedInterface
{
    use IdAware;
    use UuidAware;

    /**
     * @var integer
     *
     * @ORM\Column(name="user_id", type="integer")
     */
    protected $userId;

    /**
     * @var integer
     *
     * @ORM\Column(name="cert_id", type="integer")
     */
    protected $certId;

    /**
     * @var string
     *
     * @ORM\Column(name="extra_data", type="string")
     */
    protected $extraData;

    /**
     * @var boolean
     *
     * @ORM\Column(name="use_legacy_version", type="boolean")
     */
    protected $useLegacyVersion;

    /**
     * @var datetime
     *
     * @ORM\Column(name="earned_at", type="datetime")
     */
    protected $earnedAt;

    /**
     * @return integer
     */
    public function getUserId()
    {
        return $this->userId;
    }

    /**
     * @param string $userId
     *
     * @return self
     */
    public function setUserId($userId)
    {
        Assert::that($userId)->notNull()->integer();

        $this->userId = $userId;
        return $this;
    }

    /**
     * @return integer
     */
    public function getCertId()
    {
        return $this->certId;
    }

    /**
     * @param integer $certId
     *
     * @return self
     */
    public function setCertId($certId)
    {
        Assert::that($certId)->notNull()->integer();

        $this->certId = $certId;
        return $this;
    }

    /**
     * @return string
     */
    public function getExtraData()
    {
        return $this->extraData;
    }

    /**
     * @param string $extraData
     *
     * @return self
     */
    public function setExtraData($extraData)
    {
        Assert::that($extraData)->notNull();

        $this->extraData = $extraData;
        return $this;
    }

    /**
     * @return boolean
     */
    public function isUseLegacyVersion()
    {
        return $this->useLegacyVersion;
    }

    /**
     * @param  boolean $useLegacyVersion
     *
     * @return self
     */
    public function setUseLegacyVersion($useLegacyVersion)
    {
        $this->useLegacyVersion = $useLegacyVersion;
        return $this;
    }

    /**
     * @return \DateTime|null
     */
    public function getEarnedAt()
    {
        return $this->earnedAt;
    }

    /**
     * @param  \DateTime  $earnedAt
     *
     * @return self
     */
    public function setEarnedAt(\DateTime $earnedAt = null)
    {
        $this->earnedAt = $earnedAt;
        return $this;
    }

    /** 
    * @ORM\ManyToOne(targetEntity="EssentialEd\Core\Entity\Platform\Cert", inversedBy="certEarned")
    * @ORM\JoinColumn(name="cert_id", referencedColumnName="id")
    */
    protected $cert;

    public function getCert()
    {
        return $this->cert;
    }

    public function setCert($cert)
    {
        $this->cert = $cert;

        return $this;
    }

    /** 
    * @ORM\ManyToOne(targetEntity="EssentialEd\Core\Entity\Platform\User", inversedBy="certEarned")
    * @ORM\JoinColumn(name="user_id", referencedColumnName="id")
    */
    protected $user;

    public function getUser()
    {
        return $this->user;
    }

    public function setUser($user)
    {
        $this->user = $user;

        return $this;
    }
}
