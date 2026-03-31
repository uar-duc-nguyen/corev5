<?php

namespace EssentialEd\Core\Repository\Payment;

use EssentialEd\Core\Entity\Payment\BillingAddress;
use EssentialEd\Core\Repository\EntityRepository;

class BillingAddressRepository extends EntityRepository
{

    /**
     * @param int $id
     *
     * @return BillingAddress | null
     */
    public function getByUserId($id)
    {
        return $this->findOneBy([
            'userId' => $id,
        ]);
    }
}