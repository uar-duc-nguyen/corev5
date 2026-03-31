<?php

namespace EssentialEd\Core\Contracts\Repository\Platform;

interface ProductRepositoryInterface
{
    /**
     * @param int $userId 
     * @param int $productId 
     * @return ProductInterface 
     */
    public function getLessonPlanUnitsList($userId, $productId);

    /**
     * @param string $productUuid 
     * @return ProductInterface 
     */
    public function getProductByUuid($productUuid);
}
