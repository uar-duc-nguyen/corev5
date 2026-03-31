<?php

namespace EssentialEd\Core\Doctrine;

use Doctrine\ORM\EntityManagerInterface as BaseEntityManagerInterface;

interface EntityManagerInterface extends BaseEntityManagerInterface
{
    public function beginTransaction();
    public function persistAndFlush($object);
    public function commit();
    public function rollBack();
}
