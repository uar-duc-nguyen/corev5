<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface SchoolInterface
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
    public function getName();

    /**
     * @param  string  $name
     *
     * @return self
     */
    public function setName($name);

    /**
     * @return string
     */
    public function getDomain();

    /**
     * @param  string  $domain
     *
     * @return self
     */
    public function setDomain($domain);

    /**
     * @return string
     */
    public function getSubdomain();

    /**
     * @param  string  $subdomain
     *
     * @return self
     */
    public function setSubdomain($subdomain);

    /**
     * @return int
     */
    public function getDefaultProductId();

    /**
     * @param  int  $productId
     *
     * @return self
     */
    public function setDefaultProductId($productId);

    /**
     * @return ProductInterface|null
     */
    public function getDefaultProduct();

    /**
     * @return DistrictInterface|null
     */
    public function getDistrict();
}