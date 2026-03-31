<?php

namespace EssentialEd\Core\Entity\Platform;

use EssentialEd\Core\Contracts\Entity\Platform\SchoolInterface;

interface UserInterface
{
    /**
     * @return int
     */
    public function getId();

    /**
     * @param int $id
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
     * @return bool
     */
    public function isActive();

    /**
     * @return bool
     */
    public function getActive();

    /**
     * @param  bool  $active
     *
     * @return self
     */
    public function setActive($active);

    /**
     * @return int
     */
    public function getUserTypeId();

    /**
     * @param int $userTypeId
     * @return self
     */
    public function setUserTypeId($userTypeId);

    /**
     * @return int
     */
    public function getDistrictId();

    /**
     * @param int $districtId
     * @return self
     */
    public function setDistrictId($districtId);

    /**
     * @return int
     */
    public function getSchoolId();

    /**
     * @param int $schoolId
     * @return self
     */
    public function setSchoolId($schoolId);

    /**
     * @return SchoolInterface|null
     */
    public function getSchool();

    /**
     * @param SchoolInterface $school
     *
     * @return UserInterface
     */
    public function setSchool($school);

    /**
     * @return string
     */
    public function getFirstName();

    /**
     * @param string $firstName
     * @return self
     */
    public function setFirstName($firstName);

    /**
     * @return string
     */
    public function getLastName();

    /**
     * @param string $lastName
     * @return self
     */
    public function setLastName($lastName);

    /**
     * @return string
     */
    public function getUsername();

    /**
     * @param string $username
     * @return self
     */
    public function setUsername($username);

    /**
     * @return string
     */
    public function getEmail();

    /**
     * @param string $email
     * @return self
     */
    public function setEmail($email);

    /**
     * @return string
     */
    public function getPassword();

    /**
     * @param string $password
     * @return self
     */
    public function setPassword($password);

    /**
     * @return string
     */
    public function getFullName();
}
