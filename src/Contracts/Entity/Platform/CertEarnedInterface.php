<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface CertEarnedInterface
{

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
     * @return integer
     */
    public function getUserId();

    /**
     * @param integer $userId
     *
     * @return self
     */
    public function setUserId($UserId);

    /**
     * @return integer
     */
    public function getCertId();

    /**
     * @param integer $certId
     *
     * @return self
     */
    public function setCertId($certId);
    
    /**
     * @return string
     */
    public function getExtraData();

    /**
     * @param string $extraData
     *
     * @return self
     */
    public function setExtraData($extraData);

     /**
     * @return string
     */
    public function isUseLegacyVersion();

    /**
     * @param string $useLegacyVersion
     *
     * @return self
     */
    public function setUseLegacyVersion($useLegacyVersion);

    /**
     * @return \DateTime|null
     */
    public function getEarnedAt();

    /**
     * @param  \DateTime  $earnedAt
     *
     * @return self
     */
    public function setEarnedAt(\DateTime $earnedAt);
}
