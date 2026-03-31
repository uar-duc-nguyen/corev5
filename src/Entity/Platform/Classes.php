<?php

namespace EssentialEd\Core\Entity\Platform;

use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\ClassesInterface;
use EssentialEd\Core\Entity\Traits\Activatable;
use EssentialEd\Core\Entity\Traits\IdAware;

/**
 * @ORM\Table("class")
 * @ORM\Entity
 */
class Classes implements ClassesInterface
{
    use IdAware;
    use Activatable;

}
