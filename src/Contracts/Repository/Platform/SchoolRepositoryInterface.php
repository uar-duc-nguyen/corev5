<?php
namespace EssentialEd\Core\Contracts\Repository\Platform;

use Doctrine\Common\Collections\Selectable;
use Doctrine\Persistence\ObjectRepository;
use EssentialEd\Core\Contracts\Entity\Platform\SchoolInterface;

interface SchoolRepositoryInterface
{

    /**
     * @param integer $userId
     *
     * @return SchoolInterface
     */
    public function getByUserId($userId);
}