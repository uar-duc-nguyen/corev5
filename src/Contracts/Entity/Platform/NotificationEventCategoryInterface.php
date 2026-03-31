<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface NotificationEventCategoryInterface
{
    /**
     * @return int
     */
    public function getId();

    /**
     * @param  int  $id
     * @return self
     */
    public function setId($id);

    /**
     * @return string
     */
    public function getUuid();

    /**
     * @param string $uuid
     * @return self
     */
    public function setUuid($uuid);

    /**
     * @return string
     */
    public function getName();

    /**
     * @param string $name
     * @return self
     */
    public function setName($name);

    /**
     * @return int
     */
    public function getSortOrder();

    /**
     * @param int $sortOrder
     * @return self
     */
    public function setSortOrder($sortOrder);

    /**
     * @return \DateTime
     */
    public function getCreatedAt();

    /**
     * @param \DateTime $createdAt
     * @return self
     */
    public function setCreatedAt(\DateTime $createdAt);

    /**
     * @return \DateTime|null
     * 
     */
    public function getUpdatedAt();

    /**
     * @param \DateTime|null $updatedAt
     * @return self
     */
    public function setUpdatedAt(\DateTime $updatedAt);
}
