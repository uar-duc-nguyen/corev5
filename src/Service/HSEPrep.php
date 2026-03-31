<?php

namespace EssentialEd\Core\Service;

use EssentialEd\Core\Entity\Platform\UserInterface;

abstract class HSEPrep extends HSELifeSkills
{
    public function getUpgrades()
    {
        return [UpgradeOptionLogicEntity::HSE_PLUS_DISCOUNT_UUID => UpgradeOptionLogicEntity::HSE_PLUS_BUNDLE_UUID];
    }

    public function replacesBundles()
    {
        return [
        	UpgradeOptionLogicEntity::GED_MARKETPLACE_WT_BUNDLE_UUID,
        ];
    }
}
