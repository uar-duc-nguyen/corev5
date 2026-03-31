<?php

namespace EssentialEd\Core\Contracts\Entity\Platform;

interface CourseInterface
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
    
}
