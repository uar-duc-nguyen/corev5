<?php

namespace EssentialEd\Core\Service;

use EssentialEd\Core\Entity\Platform\UserInterface;

abstract class GEDMP extends HSELifeSkills
{

    public function getUpgrades()
    {
        return [UpgradeOptionLogicEntity::HSE_PLUS_DISCOUNT_UUID => UpgradeOptionLogicEntity::HSE_PLUS_BUNDLE_UUID];
    }
}
