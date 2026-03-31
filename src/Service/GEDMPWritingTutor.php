<?php

namespace EssentialEd\Core\Service;

use EssentialEd\Core\Entity\Platform\UserInterface;

class GEDMPWritingTutor extends GEDMP
{

    protected $matrix = [
        self::NEW_PURCHASE => [],
        self::UPGRADE_PURCHASE => [],
    ];

    public function getUpgrades()
    {
        return [
            UpgradeOptionLogicEntity::HSE_PREP_DISCOUNT_UUID => UpgradeOptionLogicEntity::HSE_PREP_BUNDLE_UUID,
            UpgradeOptionLogicEntity::HSE_PLUS_DISCOUNT_UUID => UpgradeOptionLogicEntity::HSE_PLUS_BUNDLE_UUID,
        ];
    }
}
