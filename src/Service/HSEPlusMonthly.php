<?php

namespace EssentialEd\Core\Service;

use EssentialEd\Core\Entity\Platform\UserInterface;

class HSEPlusMonthly extends HSEPlus
{

    protected $matrix = [
        self::NEW_PURCHASE => [
            UpgradeOptionLogicEntity::WORK_READY_MONTHLY => false,
            UpgradeOptionLogicEntity::WORK_READY_ONE_TIME => true,

            UpgradeOptionLogicEntity::HSE_PREP_MONTHLY => false,
            UpgradeOptionLogicEntity::HSE_PREP_ONE_TIME => false,

            UpgradeOptionLogicEntity::HSE_PLUS_MONTHLY => false,
            UpgradeOptionLogicEntity::HSE_PLUS_ONE_TIME => false,

            UpgradeOptionLogicEntity::GED_MARKETPLACE_WT => false,
            UpgradeOptionLogicEntity::GED_MARKETPLACE_ACADEMY => false,
        ],
        self::UPGRADE_PURCHASE => [
            UpgradeOptionLogicEntity::WORK_READY_MONTHLY => false,
            UpgradeOptionLogicEntity::WORK_READY_ONE_TIME => false,

            UpgradeOptionLogicEntity::HSE_PREP_MONTHLY => false,
            UpgradeOptionLogicEntity::HSE_PREP_ONE_TIME => false,

            UpgradeOptionLogicEntity::HSE_PLUS_MONTHLY => false,
            UpgradeOptionLogicEntity::HSE_PLUS_ONE_TIME => false,

            UpgradeOptionLogicEntity::GED_MARKETPLACE_WT => false,
            UpgradeOptionLogicEntity::GED_MARKETPLACE_ACADEMY => false,
        ],
    ];

    public function getUpgrades()
    {
        return [UpgradeOptionLogicEntity::HSE_PLUS_DISCOUNT_UUID => UpgradeOptionLogicEntity::HSE_PLUS_BUNDLE_UUID];
    }
}
