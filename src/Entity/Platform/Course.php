<?php

namespace EssentialEd\Core\Entity\Platform;

use Doctrine\ORM\Mapping as ORM;
use EssentialEd\Core\Contracts\Entity\Platform\CourseInterface;
use EssentialEd\Core\Entity\Traits\IdAware;

/**
 * @ORM\Table("course")
 * @ORM\Entity
 */
class Course implements CourseInterface
{
    use IdAware;

}
