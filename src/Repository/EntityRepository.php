<?php

namespace EssentialEd\Core\Repository;

use Doctrine\DBAL\Statement;
use Doctrine\ORM\EntityRepository as BaseEntityRepository;

class EntityRepository extends BaseEntityRepository
{
    public function create(array $attributes = array())
    {
        $class = $this->_class->name;
        $model = new $class();

        foreach ($attributes as $name => $value) {
            $setter = $this->generateSetterByFieldName($name);

            if (method_exists($model, $setter)) {
                $model->$setter($value);
            }
        }

        return $model;
    }

    private function generateSetterByFieldName($fieldName)
    {
        $arr = explode('_', $fieldName);

        foreach ($arr as &$item) {
            $item = ucfirst($item);
        }

        return 'set' . implode('', $arr);
    }

    /**
     * Executes a statement and returns a resource from which results can be retrieved
     *
     * Its necessary because doctrine statement & result API has changed with v2.13 (requires PHP 7.1+).
     * Our PHP 5 systems have older version of doctrine/dbal (~2.4.5) which fetches results directly from statements,
     * while newer doctrine API fetches results from result of a statement
     *
     * @param Statement $stmt
     * @return \Doctrine\DBAL\Result|Statement
     * @throws \Doctrine\DBAL\Exception
     * @see https://www.doctrine-project.org/2021/03/29/dbal-2.13.html
     */
    protected function executeStatement(Statement $stmt)
    {
        if (PHP_MAJOR_VERSION == 5) {
            $stmt->execute();
            return $stmt;
        } else {
            $result = $stmt->execute();
            return $result;
        }
    }
}
