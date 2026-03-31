<?php

namespace EssentialEd\Core\Service;

use EssentialEd\Core\Entity\Platform\UserInterface;

class GEDMPAcademy extends GEDMP
{

    protected $matrix = [
    	self::NEW_PURCHASE => [],
        self::UPGRADE_PURCHASE => [],
    ];
}
