<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface UnitInterface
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
    public function getName();

    /**
     * @param  string  $name
     *
     * @return self
     */
    public function setName($name);

    /**
     * @return boolean
     */
    public function isDeleted();

    /**
     * @param  boolean  $deleted
     *
     * @return self
     */
    public function setDeleted($deleted);    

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
    public function getIcon();

    /**
     * @param  string  $icon
     *
     * @return self
     */
    public function setIcon($icon);

    /**
     * @return boolean
     */
    public function isVirtualTutor();

    /**
     * @param  boolean  $virtualTutor
     *
     * @return self
     */
    public function setVirtualTutor($virtualTutor);
}