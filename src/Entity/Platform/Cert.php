<?php

namespace EssentialEd\Core\Entity\Platform;

use Assert\Assert;
use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\CertInterface;
use EssentialEd\Core\Entity\Traits\IdAware;
use EssentialEd\Core\Entity\Traits\UuidAware;

/**
 * @ORM\Table("cert")
 * @ORM\Entity(repositoryClass=CertRepository::class)
 */
class Cert implements CertInterface
{
    use IdAware;
    use UuidAware;
    
    /**
     * @var string
     *
     * @ORM\Column(name="title", type="string")
     */
    protected $title;

    /**
     * @var string
     *
     * @ORM\Column(name="description", type="string")
     */
    protected $description;

    /**
     * @var boolean
     *
     * @ORM\Column(name="student_cert", type="boolean")
     */
    protected $studentCert;

    /**
     * @var string
     *
     * @ORM\Column(name="thumbnail", type="string")
     */
    protected $thumbnail;

    /**
     * @var string
     *
     * @ORM\Column(name="tracking_url", type="string")
     */
    protected $trackingUrl;

    /**
     * @var string
     *
     * @ORM\Column(name="certificate_template", type="string")
     */
    protected $certificateTemplate;

    /**
     * @var string
     *
     * @ORM\Column(name="generation_params", type="string")
     */
    protected $generationParams;

    /**
     * @var string
     *
     * @ORM\Column(name="generation_logic_class", type="string")
     */
    protected $generationLogicClass;

    /**
     * @var string
     *
     * @ORM\Column(name="created_at", type="datetime")
     */
    protected $createdAt;

    /**
     * @var datetime
     *
     * @ORM\Column(name="updated_at", type="datetime")
     */
    protected $updatedAt;

    /**
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @param  string  $title
     *
     * @return self
     */
    public function setTitle($title)
    {
        Assert::that($title)->notNull()->string();

        $this->title = $title;
        return $this;
    }

    /**
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * @param  string  $description
     *
     * @return self
     */
    public function setDescription($description)
    {
        Assert::that($description)->notNull()->string();

        $this->description = $description;
        return $this;
    }

    /**
     * @return boolean
     */
    public function isStudentCert()
    {
        return $this->studentCert;
    }

    /**
     * @param  boolean $studentCert
     *
     * @return self
     */
    public function setStudentCert($studentCert)
    {
        $this->studentCert = $studentCert;
        return $this;
    }

    /**
     * @return string
     */
    public function getThumbnail()
    {
        return $this->thumbnail;
    }

    /**
     * @param  string  $thumbnail
     *
     * @return self
     */
    public function setThumbnail($thumbnail)
    {
        $this->thumbnail = $thumbnail;
        return $this;
    }

    /**
     * @return string
     */
    public function getTrackingUrl()
    {
        return $this->trackingUrl;
    }

    /**
     * @param  string  $trackingUrl
     *
     * @return self
     */
    public function setTrackingUrl($trackingUrl)
    {
        $this->trackingUrl = $trackingUrl;
        return $this;
    }

    /**
     * @return string
     */
    public function getCertificateTemplate()
    {
        return $this->certificateTemplate;
    }

    /**
     * @param  string  $certificateTemplate
     *
     * @return self
     */
    public function setCertificateTemplate($certificateTemplate)
    {
        $this->certificateTemplate = $certificateTemplate;
        return $this;
    }

    /**
     * @return string
     */
    public function getGenerationParams()
    {
        return $this->generationParams;
    }

    /**
     * @param  string  $generationParams
     *
     * @return self
     */
    public function setGenerationParams($generationParams)
    {
        $this->generationParams = $generationParams;
        return $this;
    }


    /**
     * @return string
     */
    public function getGenerationLogicClass()
    {
        return $this->generationLogicClass;
    }

    /**
     * @param  string  $generationLogicClass
     *
     * @return self
     */
    public function setGenerationLogicClass($generationLogicClass)
    {
        Assert::that($userId)->notNull();
        $this->generationLogicClass = $generationLogicClass;
        return $this;
    }

    /**
     *
     * @return  \DateTime
     */
    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    /**
     *
     * @param  \DateTime  $createdAt
     *
     * @return  self
     */
    public function setCreatedAt(\DateTime $createdAt)
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    /**
     *
     * @return  \DateTime
     */
    public function getUpdatedAt()
    {
        return $this->updatedAt;
    }

    /**
     *
     * @param  \DateTime  $updatedAt
     *
     * @return  self
     */
    public function setUpdatedAt(\DateTime $updatedAt)
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function getThumbnailUrl()
    {
        if(!is_null($this->thumbnail)) {
            return asset("uploads/{$this->thumbnail}");
        }

        return asset("certificates/default.jpg");
    }

    public function getPdfFilenameFromTitle()
    {
        return str_replace(' ', '_', strtolower($this->title)) . '.pdf';
    }

    /**
     * @ORM\OneToMany(targetEntity="EssentialEd\Core\Entity\Platform\CertEarned", mappedBy="certEarned")
     */
    protected $certEarned;
}
