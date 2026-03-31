<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface CertInterface
{

    /**
     * @return int
     */
    public function getId();

    /**
     * @param  int  $id
     *
     * @return self
     */
    public function setId($id);

    /**
     * @return string
     */
    public function getUuid();

    /**
     * @param  string  $uuid
     *
     * @return self
     */
    public function setUuid($uuid);

    /**
     * @return string
     */
    public function getDescription();

    /**
     * @param  string  $description
     *
     * @return self
     */
    public function setDescription($description);

    /**
     * @return string
     */
    public function getTitle();

    /**
     * @param  string  $title
     *
     * @return self
     */
    public function setTitle($title);

    /**
     * @return boolean
     */
    public function isStudentCert();

    /**
     * @param  boolean $studentCert
     *
     * @return self
     */
    public function setStudentCert($studentCert);

    /**
     * @return string
     */
    public function getThumbnail();

    /**
     * @param  string  $thumbnail
     *
     * @return self
     */
    public function setThumbnail($thumbnail);

    /**
     * @return string
     */
    public function getTrackingUrl();

    /**
     * @param  string  $trackingUrl
     *
     * @return self
     */
    public function setTrackingUrl($trackingUrl);

    /**
     * @return string
     */
    public function getCertificateTemplate();

    /**
     * @param  string  $certificateTemplate
     *
     * @return self
     */
    public function setCertificateTemplate($certificateTemplate);

    /**
     * @return string
     */
    public function getGenerationParams();

    /**
     * @param  string  $generationParams
     *
     * @return self
     */
    public function setGenerationParams($generationParams);


    /**
     * @return string
     */
    public function getGenerationLogicClass();

    /**
     * @param  string  $generationLogicClass
     *
     * @return self
     */
    public function setGenerationLogicClass($generationLogicClass);

    /**
     * @return \DateTime|null
     */
    public function getCreatedAt();

    /**
     * @param  \DateTime  $createdAt
     *
     * @return self
     */
    public function setCreatedAt(\DateTime $createdAt);

    /**
     * @return \DateTime|null
     */
    public function getUpdatedAt();

    /**
     * @param  \DateTime  $updatedAt
     *
     * @return self
     */
    public function setUpdatedAt(\DateTime $updatedAt);
}
