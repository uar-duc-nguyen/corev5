<?php

namespace EssentialEd\Core\Service;

use EssentialEd\Core\Entity\Platform\UserInterface;

abstract class HSEPlus extends HSELifeSkills
{
    public function replacesBundles()
    {
        return [
        	UpgradeOptionLogicEntity::HSE_PREP_BUNDLE_UUID,
        	UpgradeOptionLogicEntity::WORK_READY_BUNDLE_UUID,
        	UpgradeOptionLogicEntity::GED_MARKETPLACE_ACADEMY_BUNDLE_UUID,
        	UpgradeOptionLogicEntity::GED_MARKETPLACE_WT_BUNDLE_UUID,
        ];
    }
}
