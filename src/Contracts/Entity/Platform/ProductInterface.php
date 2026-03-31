<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface ProductInterface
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
    public function getTitle();

    /**
     * @param  string  $title
     *
     * @return self
     */
    public function setTitle($title);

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
     * @return \DateTime|null
     */
    public function getDeletedAt();

    /**
     * @param  \DateTime  $deletedAt
     *
     * @return self
     */
    public function setDeletedAt(\DateTime $deletedAt);
}