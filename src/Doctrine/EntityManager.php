<?php

namespace EssentialEd\Core\Doctrine;

use Doctrine\ORM\Decorator\EntityManagerDecorator;

class EntityManager extends EntityManagerDecorator implements EntityManagerInterface
{
    public function beginTransaction()
    {
        return $this->getConnection()->beginTransaction();
    }

    public function persistAndFlush($object)
    {
        $this->persist($object);
        $this->flush();
    }

    public function commit()
    {
        $this->getConnection()->commit();
    }

    public function rollBack()
    {
        $this->getConnection()->rollBack();
    }
}
